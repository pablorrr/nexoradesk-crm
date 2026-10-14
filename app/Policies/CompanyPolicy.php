<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Company $company): bool
    {
        return $this->hasAccessToCompany($user, $company);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Company $company): bool
    {
        return $this->hasAccessToCompany($user, $company);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Company $company): bool
    {
        return $this->hasAccessToCompany($user, $company);
    }

    /**
     * Determine whether the user can bulk delete models.
     */
    public function bulkDelete(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Company $company): bool
    {
        return $this->hasAccessToCompany($user, $company);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Company $company): bool
    {
        return $this->hasAccessToCompany($user, $company);
    }

    /**
     * Check whether the user can access the company.
     */
    private function hasAccessToCompany(User $user, Company $company): bool
    {
        // Administrator ma dostęp do wszystkich firm.
        if ($user->isAdmin()) {
            return true;
        }

        // Właściciel firmy ma do niej dostęp.
        if ($user->id === $company->user_id) {
            return true;
        }

        // Manager ma dostęp do firm przypisanych mu pracowników.
        if ($user->isManager()) {
            return $user->employees()
                ->where('role', 'employee')
                ->whereHas('companies', function ($query) use ($company) {
                    $query->where('companies.id', $company->id);
                })
                ->exists();
        }

        return false;
    }
}
