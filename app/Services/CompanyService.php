<?php

namespace App\Services;

use App\Repositories\CompanyRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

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

    public function getCompanyById(int $id, array $with = []): ?\App\Models\Company
    {
        if (!empty($with)) {
            $this->companyRepository->with($with);
        }
        return $this->companyRepository->find($id);
    }

    public function createCompany(array $data): \App\Models\Company
    {
        $data['user_id'] = auth()->id();
        return $this->companyRepository->create($data);
    }

    public function updateCompany(int $id, array $data): \App\Models\Company
    {
        return $this->companyRepository->update($id, $data);
    }

    public function deleteCompany(int $id): bool
    {
        return $this->companyRepository->delete($id);
    }

    public function searchCompanies(string $term): Collection
    {
        return $this->companyRepository->searchByName($term);
    }
}
