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

    public function __construct(
        DealRepository $dealRepository,
        DealStageRepository $dealStageRepository,
        ContactRepository $contactRepository,
        CompanyRepository $companyRepository
    ) {
        $this->dealRepository = $dealRepository;
        $this->dealStageRepository = $dealStageRepository;
        $this->contactRepository = $contactRepository;
        $this->companyRepository = $companyRepository;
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
        /*
         * user_id is never accepted from the request.
         * It is assigned by the repository from the authenticated user.
         */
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
        }

        return $this->dealRepository
            ->createForCurrentUser($data);
    }

    /**
     * Update a deal only if it belongs to the current user.
     */
    public function updateDeal(int $id, array $data): Deal
    {
        /*
         * user_id cannot be changed through an update request.
         */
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
        }

        return $this->dealRepository
            ->updateForCurrentUser($id, $data);
    }

    /**
     * Move a deal to another stage only if it belongs
     * to the current user.
     */
    public function updateDealStage(
        int $dealId,
        int $stageId
    ): Deal {
        $stage = $this->dealStageRepository->find($stageId);

        if (!$stage) {
            throw new \Exception('Deal stage not found');
        }

        return $this->dealRepository
            ->updateForCurrentUser($dealId, [
                'deal_stage_id' => $stageId,
            ]);
    }

    /**
     * Delete a deal only if it belongs to the current user.
     */
    public function deleteDeal(int $id): bool
    {
        return $this->dealRepository
            ->deleteForCurrentUser($id);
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
     * SoftDelete multiple deals belonging to the current user.
     */
    public function bulkDeleteDeals(array $ids): int
    {
        return $this->dealRepository
            ->bulkDeleteForCurrentUser($ids);
    }

    /**
     * Restore a deleted deal belonging to the current user.
     */
    public function restoreDeal(int $id): ?Deal
    {
        return $this->dealRepository
            ->restoreForCurrentUser($id);
    }

    /**
     * Mark a deal as won only if it belongs to the current user.
     */
    public function markAsWon(int $id): Deal
    {
        return $this->dealRepository
            ->updateForCurrentUser($id, [
                'is_won' => true,
                'is_lost' => false,
                'actual_close_date' => now(),
            ]);
    }

    /**
     * Mark a deal as lost only if it belongs to the current user.
     */
    public function markAsLost(int $id): Deal
    {
        return $this->dealRepository
            ->updateForCurrentUser($id, [
                'is_won' => false,
                'is_lost' => true,
                'actual_close_date' => now(),
            ]);
    }
}
