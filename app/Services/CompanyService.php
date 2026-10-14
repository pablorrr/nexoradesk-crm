<?php

namespace App\Services;

use App\Models\Company;
use App\Repositories\CompanyRepository;
use Illuminate\Database\Eloquent\Builder;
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

    /**
     * Buduje zapytanie uwzględniające rolę zalogowanego użytkownika.
     *
     * Admin: wszystkie firmy.
     * Manager: własne firmy i firmy przypisanych Employee.
     * Employee: wyłącznie własne firmy.
     */
    private function accessibleCompanies(bool $withTrashed = false): Builder
    {
        $user = auth()->user();

        abort_unless($user, 401);

        $query = $withTrashed
            ? Company::onlyTrashed()
            : Company::query();

        if ($user->isAdmin()) {
            return $query;
        }

        if ($user->isManager()) {
            $employeeIds = $user->employees()
                ->where('role', 'employee')
                ->select('id');

            return $query->where(function (Builder $query) use ($user, $employeeIds) {
                $query->where('user_id', $user->id)
                    ->orWhereIn('user_id', $employeeIds);
            });
        }

        return $query->where('user_id', $user->id);
    }

    public function getAllCompanies(array $filters = []): LengthAwarePaginator
    {
        $query = $this->accessibleCompanies();

        if (isset($filters['search'])) {
            $term = $filters['search'];

            $query->where(function (Builder $query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('website', 'like', "%{$term}%");
            });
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
        return $this->accessibleCompanies()
            ->with($with)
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

    public function updateCompany(int $id, array $data): Company
    {
        $company = $this->accessibleCompanies()->find($id);

        if (!$company) {
            abort(404);
        }

        $oldValues = $company->only(array_keys($data));

        $company->update($data);
        $company->refresh();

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
        $company = $this->accessibleCompanies()->find($id);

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
     * Lista usuniętych firm dostępnych dla zalogowanego użytkownika.
     */
    public function getDeletedCompanies(): Collection
    {
        return $this->accessibleCompanies(true)
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Masowe SoftDelete tylko firm dostępnych dla zalogowanego użytkownika.
     */
    public function bulkDeleteCompanies(array $ids): int
    {
        $companies = $this->accessibleCompanies()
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
        $company = $this->accessibleCompanies(true)->find($id);

        if (!$company) {
            return null;
        }

        $company->restore();
        $company->refresh();

        $this->activityService->log(
            $company,
            'restored',
            "Company {$company->name} was restored."
        );

        return $company;
    }

    public function searchCompanies(string $term): Collection
    {
        return $this->accessibleCompanies()
            ->where('name', 'like', "%{$term}%")
            ->get();
    }
}
