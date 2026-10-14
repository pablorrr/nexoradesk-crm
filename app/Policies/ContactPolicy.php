<?php

namespace App\Policies;

use App\Models\Contact;
use App\Models\User;

class ContactPolicy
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
    public function view(User $user, Contact $contact): bool
    {
        return $this->hasAccessToContact($user, $contact);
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
    public function update(User $user, Contact $contact): bool
    {
        return $this->hasAccessToContact($user, $contact);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Contact $contact): bool
    {
        return $this->hasAccessToContact($user, $contact);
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
    public function restore(User $user, Contact $contact): bool
    {
        return $this->hasAccessToContact($user, $contact);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Contact $contact): bool
    {
        return $this->hasAccessToContact($user, $contact);
    }

    /**
     * Check whether the user can access the contact.
     */
    private function hasAccessToContact(User $user, Contact $contact): bool
    {
        // Administrator ma dostęp do wszystkich kontaktów.
        if ($user->isAdmin()) {
            return true;
        }

        // Właściciel kontaktu ma do niego dostęp.
        if ($user->id === $contact->user_id) {
            return true;
        }

        // Manager ma dostęp do kontaktów przypisanych mu pracowników.
        if ($user->isManager()) {
            return $user->employees()
                ->where('role', 'employee')
                ->whereHas('contacts', function ($query) use ($contact) {
                    $query->where('contacts.id', $contact->id);
                })
                ->exists();
        }

        return false;
    }
}
