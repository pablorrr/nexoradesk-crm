<?php

namespace App\Services;

use App\Repositories\DealRepository;
use App\Repositories\DealStageRepository;
use App\Repositories\ContactRepository;
use App\Repositories\CompanyRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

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

    public function getAllDeals(array $filters = []): LengthAwarePaginator
    {
        $query = $this->dealRepository->withRelations();

        if (isset($filters['search'])) {
            $query->search($filters['search'], ['name', 'description']);
        }

        if (isset($filters['stage_id'])) {
            $query->where('deal_stage_id', $filters['stage_id']);
        }

        if (isset($filters['contact_id'])) {
            $query->where('contact_id', $filters['contact_id']);
        }

        if (isset($filters['company_id'])) {
            $query->where('company_id', $filters['company_id']);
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

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getDealById(int $id): ?\App\Models\Deal
    {
        return $this->dealRepository->withRelations()->find($id);
    }

    public function createDeal(array $data): \App\Models\Deal
    {
        if (isset($data['contact_id'])) {
            $contact = $this->contactRepository->find($data['contact_id']);
            if (!$contact) {
                throw new \Exception('Contact not found');
            }
        }

        if (isset($data['company_id'])) {
            $company = $this->companyRepository->find($data['company_id']);
            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        if (isset($data['deal_stage_id'])) {
            $stage = $this->dealStageRepository->find($data['deal_stage_id']);
            if (!$stage) {
                throw new \Exception('Deal stage not found');
            }
        }

        return $this->dealRepository->create($data);
    }

    public function updateDeal(int $id, array $data): \App\Models\Deal
    {
        if (isset($data['contact_id'])) {
            $contact = $this->contactRepository->find($data['contact_id']);
            if (!$contact) {
                throw new \Exception('Contact not found');
            }
        }

        if (isset($data['company_id'])) {
            $company = $this->companyRepository->find($data['company_id']);
            if (!$company) {
                throw new \Exception('Company not found');
            }
        }

        if (isset($data['deal_stage_id'])) {
            $stage = $this->dealStageRepository->find($data['deal_stage_id']);
            if (!$stage) {
                throw new \Exception('Deal stage not found');
            }
        }

        return $this->dealRepository->update($id, $data);
    }

    public function updateDealStage(int $dealId, int $stageId): \App\Models\Deal
    {
        $stage = $this->dealStageRepository->find($stageId);
        if (!$stage) {
            throw new \Exception('Deal stage not found');
        }

        return $this->dealRepository->update($dealId, ['deal_stage_id' => $stageId]);
    }

    public function deleteDeal(int $id): bool
    {
        return $this->dealRepository->delete($id);
    }

    public function markAsWon(int $id): \App\Models\Deal
    {
        return $this->dealRepository->update($id, [
            'is_won' => true,
            'is_lost' => false,
            'actual_close_date' => now(),
        ]);
    }

    public function markAsLost(int $id): \App\Models\Deal
    {
        return $this->dealRepository->update($id, [
            'is_won' => false,
            'is_lost' => true,
            'actual_close_date' => now(),
        ]);
    }
}
