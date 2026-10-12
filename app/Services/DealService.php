<?php

namespace App\Services;

use App\Models\Deal;
use App\Repositories\DealRepository;
use App\Repositories\DealStageRepository;
use App\Repositories\ContactRepository;
use App\Repositories\CompanyRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class DealService
{
    private DealRepository $dealRepository;
    private DealStageRepository $dealStageRepository;
    private ContactRepository $contactRepository;
    private CompanyRepository $companyRepository;
    private ActivityService $activityService;

    public function __construct(
        DealRepository $dealRepository,
        DealStageRepository $dealStageRepository,
        ContactRepository $contactRepository,
        CompanyRepository $companyRepository,
        ActivityService $activityService
    ) {
        $this->dealRepository = $dealRepository;
        $this->dealStageRepository = $dealStageRepository;
        $this->contactRepository = $contactRepository;
        $this->companyRepository = $companyRepository;
        $this->activityService = $activityService;
    }

    /**
     * Get only deals belonging to the current user.
     */
    public function getAllDeals(array $filters = []): LengthAwarePaginator
    {
        $query = $this->dealRepository
            ->forCurrentUser()
            ->withRelations();

        if (isset($filters['search'])) {
            $query->search(
                $filters['search'],
                ['name', 'description']
            );
        }

        if (isset($filters['stage_id'])) {
            $query->where(
                'deal_stage_id',
                '=',
                $filters['stage_id']
            );
        }

        if (isset($filters['contact_id'])) {
            $query->where(
                'contact_id',
                '=',
                $filters['contact_id']
            );
        }

        if (isset($filters['company_id'])) {
            $query->where(
                'company_id',
                '=',
                $filters['company_id']
            );
        }

        if (isset($filters['status'])) {
            if ($filters['status'] === 'active') {
                $query->active();
            } elseif ($filters['status'] === 'won') {
                $query->won();
            } elseif ($filters['status'] === 'lost') {
                $query->lost();
            }
        }

        return $query->paginate(
            $filters['per_page'] ?? 15
        );
    }

    /**
     * Get a deal only if it belongs to the current user.
     */
    public function getDealById(int $id): ?Deal
    {
        return $this->dealRepository
            ->withRelations()
            ->findForCurrentUser($id);
    }

    /**
     * Create a deal for the current user.
     */
    public function createDeal(array $data): Deal
    {
        unset($data['user_id']);

        if (isset($data['contact_id'])) {
            $contact = $this->contactRepository->find(
                $data['contact_id']
            );

            if (!$contact) {
                throw new \Exception('Contact not found');
            }
        }

        if (isset($data['company_id'])) {
            $company = $this->companyRepository->find(
                $data['company_id']
            );

            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        if (isset($data['deal_stage_id'])) {
            $stage = $this->dealStageRepository->find(
                $data['deal_stage_id']
            );

            if (!$stage) {
                throw new \Exception('Deal stage not found');
            }

            $data = $this->applyStageStatus($data, $stage);
        }

        $deal = $this->dealRepository
            ->createForCurrentUser($data);

        $this->activityService->log(
            $deal,
            'created',
            "Deal {$deal->name} was created."
        );

        return $deal;
    }

    /**
     * Update a deal only if it belongs to the current user.
     */
    public function updateDeal(int $id, array $data): Deal
    {
        unset($data['user_id']);

        $deal = $this->dealRepository
            ->findForCurrentUser($id);

        if (!$deal) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        if (isset($data['contact_id'])) {
            $contact = $this->contactRepository->find(
                $data['contact_id']
            );

            if (!$contact) {
                throw new \Exception('Contact not found');
            }
        }

        if (isset($data['company_id'])) {
            $company = $this->companyRepository->find(
                $data['company_id']
            );

            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        if (isset($data['deal_stage_id'])) {
            $stage = $this->dealStageRepository->find(
                $data['deal_stage_id']
            );

            if (!$stage) {
                throw new \Exception('Deal stage not found');
            }

            $stageChanged = (int) $deal->deal_stage_id
                !== (int) $data['deal_stage_id'];

            if ($stageChanged) {
                $data = $this->applyStageStatus($data, $stage, $deal);
            }
        }

        $oldValues = $deal->only(array_keys($data));

        $oldStageId = $deal->deal_stage_id;
        $newStageId = $data['deal_stage_id'] ?? $oldStageId;

        $deal = $this->dealRepository
            ->updateForCurrentUser($id, $data);

        $this->activityService->log(
            $deal,
            'updated',
            "Deal {$deal->name} was updated.",
            json_encode($oldValues),
            json_encode($data)
        );

        if (
            isset($data['deal_stage_id']) &&
            (int) $oldStageId !== (int) $newStageId
        ) {
            $oldStage = $this->dealStageRepository->find($oldStageId);
            $newStage = $this->dealStageRepository->find($newStageId);

            $this->activityService->log(
                $deal,
                'stage_changed',
                "Deal {$deal->name} stage was changed.",
                $oldStage?->name,
                $newStage?->name
            );
        }

        return $deal;
    }

    /**
     * Move a deal to another stage and synchronize its status.
     */
    public function updateDealStage(
        int $dealId,
        int $stageId
    ): Deal {
        $stage = $this->dealStageRepository->find($stageId);

        if (!$stage) {
            throw new \Exception('Deal stage not found');
        }

        $deal = $this->dealRepository
            ->findForCurrentUser($dealId);

        if (!$deal) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        $oldStage = $this->dealStageRepository->find(
            $deal->deal_stage_id
        );

        if ((int) $deal->deal_stage_id === (int) $stageId) {
            return $deal;
        }

        $updates = $this->applyStageStatus(
            ['deal_stage_id' => $stageId],
            $stage,
            $deal
        );

        $deal = $this->dealRepository
            ->updateForCurrentUser($dealId, $updates);

        $this->activityService->log(
            $deal,
            'stage_changed',
            "Deal {$deal->name} stage was changed.",
            $oldStage?->name,
            $stage->name
        );

        return $deal;
    }

    /**
     * Synchronize deal status with its pipeline stage.
     *
     * Closed Won  -> is_won = true
     * Closed Lost -> is_lost = true
     * Other stages -> active deal
     */
    private function applyStageStatus(
        array $data,
              $stage,
        ?Deal $deal = null
    ): array {
        $stageName = strtolower(trim($stage->name));

        if ($stageName === 'closed won') {
            $data['is_won'] = true;
            $data['is_lost'] = false;
            $data['actual_close_date'] =
                $deal?->actual_close_date ?? now();
        } elseif ($stageName === 'closed lost') {
            $data['is_won'] = false;
            $data['is_lost'] = true;
            $data['actual_close_date'] =
                $deal?->actual_close_date ?? now();
        } else {
            $data['is_won'] = false;
            $data['is_lost'] = false;
            $data['actual_close_date'] = null;
        }

        return $data;
    }

    /**
     * Delete a deal only if it belongs to the current user.
     */
    public function deleteDeal(int $id): bool
    {
        $deal = $this->dealRepository
            ->findForCurrentUser($id);

        if (!$deal) {
            return false;
        }

        $deleted = $this->dealRepository
            ->deleteForCurrentUser($id);

        if ($deleted) {
            $this->activityService->log(
                $deal,
                'deleted',
                "Deal {$deal->name} was deleted."
            );
        }

        return $deleted;
    }

    /**
     * Get deleted deals belonging to the current user.
     */
    public function getDeletedDeals(): Collection
    {
        return $this->dealRepository
            ->getDeletedForCurrentUser();
    }

    /**
     * Soft delete multiple deals belonging to the current user.
     */
    public function bulkDeleteDeals(array $ids): int
    {
        $deals = Deal::query()
            ->where('user_id', '=', auth()->id())
            ->whereIn('id', $ids)
            ->get();

        foreach ($deals as $deal) {
            $deal->delete();

            $this->activityService->log(
                $deal,
                'deleted',
                "Deal {$deal->name} was deleted."
            );
        }

        return $deals->count();
    }

    /**
     * Restore a deleted deal belonging to the current user.
     */
    public function restoreDeal(int $id): ?Deal
    {
        $deal = $this->dealRepository
            ->getDeletedForCurrentUser()
            ->firstWhere('id', $id);

        if (!$deal) {
            return null;
        }

        $deal = $this->dealRepository
            ->restoreForCurrentUser($id);

        if ($deal) {
            $this->activityService->log(
                $deal,
                'restored',
                "Deal {$deal->name} was restored."
            );
        }

        return $deal;
    }

    /**
     * Mark a deal as won only if it belongs to the current user.
     */
    public function markAsWon(int $id): Deal
    {
        $deal = $this->dealRepository
            ->findForCurrentUser($id);

        if (!$deal) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        $deal = $this->dealRepository
            ->updateForCurrentUser($id, [
                'is_won' => true,
                'is_lost' => false,
                'actual_close_date' => $deal->actual_close_date ?? now(),
            ]);

        $this->activityService->log(
            $deal,
            'updated',
            "Deal {$deal->name} was marked as won."
        );

        return $deal;
    }

    /**
     * Mark a deal as lost only if it belongs to the current user.
     */
    public function markAsLost(int $id): Deal
    {
        $deal = $this->dealRepository
            ->findForCurrentUser($id);

        if (!$deal) {
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        }

        $deal = $this->dealRepository
            ->updateForCurrentUser($id, [
                'is_won' => false,
                'is_lost' => true,
                'actual_close_date' => $deal->actual_close_date ?? now(),
            ]);

        $this->activityService->log(
            $deal,
            'updated',
            "Deal {$deal->name} was marked as lost."
        );

        return $deal;
    }
}
