<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Task;

class SearchService
{
    /**
     * Global search across companies, contacts, deals and tasks.
     *
     * Wyniki są zawsze ograniczone do aktualnie zalogowanego użytkownika.
     */
    public function search(string $term): array
    {
        $userId = auth()->id();

        $term = trim($term);

        if ($term === '') {
            return [
                'companies' => collect(),
                'contacts' => collect(),
                'deals' => collect(),
                'tasks' => collect(),
            ];
        }

        $companies = Company::query()
            ->where('user_id', $userId)
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('website', 'like', "%{$term}%");
            })
            ->get();

        $contacts = Contact::query()
            ->where('user_id', $userId)
            ->where(function ($query) use ($term) {
                $query->where('first_name', 'like', "%{$term}%")
                    ->orWhere('last_name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%");
            })
            ->with('company')
            ->get();

        $deals = Deal::query()
            ->where('user_id', $userId)
            ->where(function ($query) use ($term) {
                $query->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            })
            ->with(['contact', 'company', 'stage'])
            ->get();

        $tasks = Task::query()
            ->where('user_id', $userId)
            ->where(function ($query) use ($term) {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            })
            ->with(['company', 'contact', 'deal'])
            ->get();

        return [
            'companies' => $companies,
            'contacts' => $contacts,
            'deals' => $deals,
            'tasks' => $tasks,
        ];
    }
}
