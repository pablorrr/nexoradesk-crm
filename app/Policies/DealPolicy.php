<?php

namespace App\Policies;

use App\Models\Deal;
use App\Models\User;

class DealPolicy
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
    public function view(User $user, Deal $deal): bool
    {
        return $this->hasAccessToDeal($user, $deal);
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
    public function update(User $user, Deal $deal): bool
    {
        return $this->hasAccessToDeal($user, $deal);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Deal $deal): bool
    {
        return $this->hasAccessToDeal($user, $deal);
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
    public function restore(User $user, Deal $deal): bool
    {
        return $this->hasAccessToDeal($user, $deal);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Deal $deal): bool
    {
        return $this->hasAccessToDeal($user, $deal);
    }

    /**
     * Check whether the user can access the deal.
     */
    private function hasAccessToDeal(User $user, Deal $deal): bool
    {
        // Administrator ma dostęp do wszystkich transakcji.
        if ($user->isAdmin()) {
            return true;
        }

        // Właściciel transakcji ma do niej dostęp.
        if ($user->id === $deal->user_id) {
            return true;
        }

        // Manager ma dostęp do transakcji przypisanych mu pracowników.
        if ($user->isManager()) {
            return $user->employees()
                ->where('role', 'employee')
                ->whereHas('deals', function ($query) use ($deal) {
                    $query->where('deals.id', $deal->id);
                })
                ->exists();
        }

        return false;
    }
}
