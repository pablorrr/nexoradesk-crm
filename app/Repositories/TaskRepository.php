<?php

namespace App\Repositories;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TaskRepository extends BaseRepository
{
    public function __construct(Task $model)
    {
        parent::__construct($model);
    }

    /**
     * Pobiera zapytanie obejmujące zadania dostępne dla zalogowanego
     * użytkownika zgodnie z jego rolą.
     *
     * Admin: wszystkie zadania.
     * Manager: własne zadania i zadania przypisanych pracowników.
     * Employee: wyłącznie własne zadania.
     */
    public function accessibleToCurrentUser(): self
    {
        $user = Auth::user();

        if (!$user) {
            $this->model = Task::query()->whereRaw('1 = 0');

            return $this;
        }

        $query = Task::query();

        if ($user->role === 'admin') {
            $this->model = $query;

            return $this;
        }

        if ($user->role === 'manager') {
            $employeeIds = User::query()
                ->where('manager_id', $user->id)
                ->where('role', 'employee')
                ->select('id');

            $query->where(function (Builder $builder) use (
                $user,
                $employeeIds
            ) {
                $builder->where('user_id', $user->id)
                    ->orWhereIn('user_id', $employeeIds);
            });

            $this->model = $query;

            return $this;
        }

        $this->model = $query->where('user_id', $user->id);

        return $this;
    }

    /**
     * Pobiera zadania konkretnego użytkownika.
     *
     * Metoda zachowuje dotychczasowe działanie.
     */
    public function forUser(int $userId): self
    {
        return $this->where('user_id', '=', $userId);
    }

    /**
     * Filtruje zadania po firmie.
     */
    public function forCompany(int $companyId): self
    {
        return $this->where('company_id', '=', $companyId);
    }

    /**
     * Filtruje zadania po kontakcie.
     */
    public function forContact(int $contactId): self
    {
        return $this->where('contact_id', '=', $contactId);
    }

    /**
     * Filtruje zadania po dealu.
     */
    public function forDeal(int $dealId): self
    {
        return $this->where('deal_id', '=', $dealId);
    }

    /**
     * Filtruje zadania po statusie.
     */
    public function byStatus(string $status): self
    {
        return $this->where('status', '=', $status);
    }

    /**
     * Filtruje zadania po priorytecie.
     */
    public function byPriority(string $priority): self
    {
        return $this->where('priority', '=', $priority);
    }

    /**
     * Pobiera niezakończone zadania.
     */
    public function pending(): self
    {
        $this->model = $this->model->whereNull('completed_at');

        return $this;
    }

    /**
     * Pobiera przeterminowane, niezakończone zadania.
     */
    public function overdue(): self
    {
        $this->model = $this->model
            ->where('due_date', '<', Carbon::now())
            ->whereNull('completed_at');

        return $this;
    }

    /**
     * Pobiera zadania z najbliższym terminem.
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
     * Wyszukuje zadania po tytule i opisie.
     */
    public function searchTasks(string $term): self
    {
        return $this->search($term, [
            'title',
            'description',
        ]);
    }
}
