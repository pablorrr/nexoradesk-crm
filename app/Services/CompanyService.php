<?php

namespace App\Services;

use App\Models\Company;
use App\Repositories\CompanyRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class CompanyService
{
    private CompanyRepository $companyRepository;

    public function __construct(CompanyRepository $companyRepository)
    {
        $this->companyRepository = $companyRepository;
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

        return $this->companyRepository->create($data);
    }

    public function updateCompany(
        int $id,
        array $data
    ): Company {
        return $this->companyRepository
            ->where('user_id', '=', auth()->id())
            ->update($id, $data);
    }

    /**
     * SoftDelete pojedynczej firmy.
     */
    public function deleteCompany(int $id): bool
    {
        return $this->companyRepository
            ->where('user_id', '=', auth()->id())
            ->delete($id);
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

        return $company->fresh();
    }

    public function searchCompanies(string $term): Collection
    {
        return $this->companyRepository->searchByName($term);
    }
}
