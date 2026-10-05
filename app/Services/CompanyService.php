<?php

namespace App\Services;

use App\Models\Company;
use App\Repositories\CompanyRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyService
{
    private CompanyRepository $companyRepository;

    private ActivityService $activityService;

    public function __construct(
        CompanyRepository $companyRepository,
        ActivityService $activityService
    ) {
        $this->companyRepository = $companyRepository;
        $this->activityService = $activityService;
    }

    public function getAllCompanies(array $filters = []): LengthAwarePaginator
    {
        $query = $this->companyRepository;

        $query->where('user_id', '=', auth()->id());

        if (isset($filters['search'])) {
            $query->search($filters['search'], ['name', 'email', 'website']);
        }

        if (isset($filters['industry'])) {
            $query->where('industry', $filters['industry']);
        }

        if (isset($filters['with'])) {
            $query->with($filters['with']);
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function getCompanyById(
        int $id,
        array $with = []
    ): ?Company {
        if (!empty($with)) {
            $this->companyRepository->with($with);
        }

        return $this->companyRepository
            ->where('user_id', '=', auth()->id())
            ->find($id);
    }

    public function createCompany(array $data): Company
    {
        $data['user_id'] = auth()->id();

        $company = $this->companyRepository->create($data);

        $this->activityService->log(
            $company,
            'created',
            "Company {$company->name} was created."
        );

        return $company;
    }

    public function updateCompany(
        int $id,
        array $data
    ): Company {
        $company = $this->companyRepository
            ->where('user_id', '=', auth()->id())
            ->find($id);

        if (!$company) {
            abort(404);
        }

        $oldValues = $company->only(array_keys($data));

        $company = $this->companyRepository
            ->where('user_id', '=', auth()->id())
            ->update($id, $data);

        $this->activityService->log(
            $company,
            'updated',
            "Company {$company->name} was updated.",
            json_encode($oldValues),
            json_encode($data)
        );

        return $company;
    }

    /**
     * SoftDelete pojedynczej firmy.
     */
    public function deleteCompany(int $id): bool
    {
        $company = Company::query()
            ->where('user_id', '=', auth()->id())
            ->find($id);

        if (!$company) {
            return false;
        }

        $deleted = $company->delete();

        if ($deleted) {
            $this->activityService->log(
                $company,
                'deleted',
                "Company {$company->name} was deleted."
            );
        }

        return $deleted;
    }

    /**
     * Lista usuniętych firm zalogowanego użytkownika.
     */
    public function getDeletedCompanies(): Collection
    {
        return Company::onlyTrashed()
            ->where('user_id', '=', auth()->id())
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Masowe SoftDelete firm należących do zalogowanego użytkownika.
     */
    public function bulkDeleteCompanies(array $ids): int
    {
        $companies = Company::query()
            ->where('user_id', '=', auth()->id())
            ->whereIn('id', $ids)
            ->get();

        foreach ($companies as $company) {
            $company->delete();

            $this->activityService->log(
                $company,
                'deleted',
                "Company {$company->name} was deleted."
            );
        }

        return $companies->count();
    }

    /**
     * Przywrócenie usuniętej firmy.
     */
    public function restoreCompany(int $id): ?Company
    {
        $company = Company::onlyTrashed()
            ->where('user_id', '=', auth()->id())
            ->find($id);

        if (!$company) {
            return null;
        }

        $company->restore();

        $company = $company->fresh();

        $this->activityService->log(
            $company,
            'restored',
            "Company {$company->name} was restored."
        );

        return $company;
    }

    public function searchCompanies(string $term): Collection
    {
        return $this->companyRepository->searchByName($term);
    }
}
