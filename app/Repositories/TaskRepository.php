<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

class TaskRepository extends BaseRepository
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    /**
     * Pobiera taski należące do użytkownika.
     */
    public function forUser(int $userId): self
    {
        return $this->where('user_id', '=', $userId);
    }

    /**
     * Filtruje taski po firmie.
     */
    public function forCompany(int $companyId): self
    {
        return $this->where('company_id', '=', $companyId);
    }

    /**
     * Filtruje taski po kontakcie.
     */
    public function forContact(int $contactId): self
    {
        return $this->where('contact_id', '=', $contactId);
    }

    /**
     * Filtruje taski po dealu.
     */
    public function forDeal(int $dealId): self
    {
        return $this->where('deal_id', '=', $dealId);
    }

    /**
     * Filtruje taski po statusie.
     */
    public function byStatus(string $status): self
    {
        return $this->where('status', '=', $status);
    }

    /**
     * Filtruje taski po priorytecie.
     */
    public function byPriority(string $priority): self
    {
        return $this->where('priority', '=', $priority);
    }

    /**
     * Pobiera niezakończone taski.
     */
    public function pending(): self
    {
        return $this->where('completed_at', '=', null);
    }

    /**
     * Pobiera przeterminowane, niezakończone taski.
     */
    public function overdue(): self
    {
        $this->model = $this->model
            ->where('due_date', '<', Carbon::now())
            ->whereNull('completed_at');

        return $this;
    }

    /**
     * Pobiera taski z najbliższym terminem.
     */
    public function upcoming(): self
    {
        $this->model = $this->model
            ->whereNotNull('due_date')
            ->whereNull('completed_at')
            ->where('due_date', '>=', Carbon::now())
            ->orderBy('due_date', 'asc');

        return $this;
    }

    /**
     * Wyszukuje taski po tytule i opisie.
     */
    public function searchTasks(string $term): self
    {
        return $this->search($term, [
            'title',
            'description',
        ]);
    }
}
