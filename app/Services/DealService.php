<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Repositories\CompanyRepository;
use App\Repositories\ContactRepository;
use App\Repositories\DealRepository;
use App\Repositories\DealStageRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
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
     * Lista transakcji dostępnych dla zalogowanego użytkownika.
     *
     * Admin: wszystkie transakcje.
     * Manager: własne transakcje i transakcje przypisanych Employee.
     * Employee: wyłącznie własne transakcje.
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
     * Szczegóły transakcji dostępnej dla użytkownika.
     */
    public function getDealById(int $id): ?Deal
    {
        $deal = $this->dealRepository->findForCurrentUser($id);

        if (!$deal) {
            return null;
        }

        return $deal->load([
            'contact',
            'company',
            'stage',
        ]);
    }

    /**
     * Sprawdza, czy kontakt jest dostępny dla zalogowanego użytkownika.
     */
    private function findAccessibleContact(int $contactId): ?Contact
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $query = Contact::query();

        if (!$user->isAdmin()) {
            if ($user->isManager()) {
                $employeeIds = $user->employees()
                    ->where('role', 'employee')
                    ->select('id');

                $query->where(function ($query) use ($user, $employeeIds) {
                    $query->where('user_id', $user->id)
                        ->orWhereIn('user_id', $employeeIds);
                });
            } else {
                $query->where('user_id', $user->id);
            }
        }

        return $query->find($contactId);
    }

    /**
     * Sprawdza, czy firma jest dostępna dla zalogowanego użytkownika.
     */
    private function findAccessibleCompany(int $companyId): ?Company
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $query = Company::query();

        if (!$user->isAdmin()) {
            if ($user->isManager()) {
                $employeeIds = $user->employees()
                    ->where('role', 'employee')
                    ->select('id');

                $query->where(function ($query) use ($user, $employeeIds) {
                    $query->where('user_id', $user->id)
                        ->orWhereIn('user_id', $employeeIds);
                });
            } else {
                $query->where('user_id', $user->id);
            }
        }

        return $query->find($companyId);
    }

    /**
     * Waliduje dostęp do kontaktu i firmy powiązanych z transakcją.
     */
    private function validateRelations(array $data): void
    {
        if (
            array_key_exists('contact_id', $data)
            && $data['contact_id'] !== null
        ) {
            $contact = $this->findAccessibleContact(
                (int) $data['contact_id']
            );

            if (!$contact) {
                throw new \InvalidArgumentException(
                    'Selected contact is not available.'
                );
            }
        }

        if (
            array_key_exists('company_id', $data)
            && $data['company_id'] !== null
        ) {
            $company = $this->findAccessibleCompany(
                (int) $data['company_id']
            );

            if (!$company) {
                throw new \InvalidArgumentException(
                    'Selected company is not available.'
                );
            }
        }
    }

    /**
     * Tworzy transakcję należącą do zalogowanego użytkownika.
     */
    public function createDeal(array $data): Deal
    {
        unset($data['user_id']);

        $this->validateRelations($data);

        if (isset($data['deal_stage_id'])) {
            $stage = $this->dealStageRepository->find(
                (int) $data['deal_stage_id']
            );

            if (!$stage) {
                throw new \InvalidArgumentException(
                    'Deal stage not found.'
                );
            }

            $data = $this->applyStageStatus($data, $stage);
        }

        $deal = $this->dealRepository->createForCurrentUser($data);

        $this->activityService->log(
            $deal,
            'created',
            "Deal {$deal->name} was created."
        );

        return $deal;
    }

    /**
     * Aktualizuje transakcję dostępną dla zalogowanego użytkownika.
     */
    public function updateDeal(int $id, array $data): Deal
    {
        unset($data['user_id']);

        $deal = $this->dealRepository->findForCurrentUser($id);

        if (!$deal) {
            throw (new ModelNotFoundException())
                ->setModel(Deal::class, [$id]);
        }

        $this->validateRelations($data);

        if (isset($data['deal_stage_id'])) {
            $stage = $this->dealStageRepository->find(
                (int) $data['deal_stage_id']
            );

            if (!$stage) {
                throw new \InvalidArgumentException(
                    'Deal stage not found.'
                );
            }

            $stageChanged = (int) $deal->deal_stage_id
                !== (int) $data['deal_stage_id'];

            if ($stageChanged) {
                $data = $this->applyStageStatus(
                    $data,
                    $stage,
                    $deal
                );
            }
        }

        $oldValues = $deal->only(array_keys($data));

        $oldStageId = $deal->deal_stage_id;
        $newStageId = $data['deal_stage_id'] ?? $oldStageId;

        $deal = $this->dealRepository->updateForCurrentUser(
            $id,
            $data
        );

        $this->activityService->log(
            $deal,
            'updated',
            "Deal {$deal->name} was updated.",
            json_encode($oldValues),
            json_encode($data)
        );

        if (
            isset($data['deal_stage_id'])
            && (int) $oldStageId !== (int) $newStageId
        ) {
            $oldStage = $this->dealStageRepository->find(
                (int) $oldStageId
            );

            $newStage = $this->dealStageRepository->find(
                (int) $newStageId
            );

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
     * Zmienia etap transakcji i synchronizuje jej status.
     */
    public function updateDealStage(
        int $dealId,
        int $stageId
    ): Deal {
        $deal = $this->dealRepository->findForCurrentUser($dealId);

        if (!$deal) {
            throw (new ModelNotFoundException())
                ->setModel(Deal::class, [$dealId]);
        }

        $stage = $this->dealStageRepository->find($stageId);

        if (!$stage) {
            throw new \InvalidArgumentException(
                'Deal stage not found.'
            );
        }

        $oldStage = $this->dealStageRepository->find(
            (int) $deal->deal_stage_id
        );

        if ((int) $deal->deal_stage_id === $stageId) {
            return $deal;
        }

        $updates = $this->applyStageStatus(
            ['deal_stage_id' => $stageId],
            $stage,
            $deal
        );

        $deal = $this->dealRepository->updateForCurrentUser(
            $dealId,
            $updates
        );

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
     * Synchronizuje status transakcji z jej etapem.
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
     * Usuwa transakcję dostępną dla zalogowanego użytkownika.
     */
    public function deleteDeal(int $id): bool
    {
        $deal = $this->dealRepository->findForCurrentUser($id);

        if (!$deal) {
            return false;
        }

        $deleted = $this->dealRepository->deleteForCurrentUser($id);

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
     * Lista usuniętych transakcji dostępnych dla użytkownika.
     */
    public function getDeletedDeals(): Collection
    {
        return $this->dealRepository->getDeletedForCurrentUser();
    }

    /**
     * Masowe usuwanie transakcji dostępnych dla użytkownika.
     */
    public function bulkDeleteDeals(array $ids): int
    {
        $deals = $this->dealRepository
            ->forCurrentUser()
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
     * Przywraca usuniętą transakcję dostępną dla użytkownika.
     */
    public function restoreDeal(int $id): ?Deal
    {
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
     * Oznacza transakcję jako wygraną.
     */
    public function markAsWon(int $id): Deal
    {
        $deal = $this->dealRepository->findForCurrentUser($id);

        if (!$deal) {
            throw (new ModelNotFoundException())
                ->setModel(Deal::class, [$id]);
        }

        $deal = $this->dealRepository->updateForCurrentUser(
            $id,
            [
                'is_won' => true,
                'is_lost' => false,
                'actual_close_date' => $deal->actual_close_date ?? now(),
            ]
        );

        $this->activityService->log(
            $deal,
            'updated',
            "Deal {$deal->name} was marked as won."
        );

        return $deal;
    }

    /**
     * Oznacza transakcję jako przegraną.
     */
    public function markAsLost(int $id): Deal
    {
        $deal = $this->dealRepository->findForCurrentUser($id);

        if (!$deal) {
            throw (new ModelNotFoundException())
                ->setModel(Deal::class, [$id]);
        }

        $deal = $this->dealRepository->updateForCurrentUser(
            $id,
            [
                'is_won' => false,
                'is_lost' => true,
                'actual_close_date' => $deal->actual_close_date ?? now(),
            ]
        );

        $this->activityService->log(
            $deal,
            'updated',
            "Deal {$deal->name} was marked as lost."
        );

        return $deal;
    }
}
