<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Repositories\TaskRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    public function __construct(
        protected TaskRepository $taskRepository,
        protected ActivityService $activityService
    ) {
    }

    /**
     * Zwraca zapytanie uwzględniające rolę zalogowanego użytkownika.
     *
     * Admin   - wszystkie zadania.
     * Manager - własne zadania i zadania przypisanych Employee.
     * Employee - wyłącznie własne zadania.
     */
    protected function accessibleTasks(): Builder
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Task::query();

        if ($user->role === 'admin') {
            return $query;
        }

        if ($user->role === 'manager') {
            $employeeIds = User::query()
                ->where('manager_id', $user->id)
                ->where('role', 'employee')
                ->pluck('id');

            return $query->where(function (Builder $query) use (
                $user,
                $employeeIds
            ) {
                $query->where('user_id', $user->id)
                    ->orWhereIn('user_id', $employeeIds);
            });
        }

        return $query->where('user_id', $user->id);
    }

    /**
     * Pobiera dostępne zadania.
     */
    public function getUserTasks(): Collection
    {
        return $this->accessibleTasks()
            ->with(['company', 'contact', 'deal'])
            ->orderBy('due_date', 'asc')
            ->get();
    }

    /**
     * Pobiera dostępne zadania z paginacją.
     */
    public function getUserTasksPaginated(
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->accessibleTasks()
            ->with(['company', 'contact', 'deal'])
            ->orderBy('due_date', 'asc')
            ->paginate($perPage);
    }

    /**
     * Pobiera usunięte zadania dostępne dla użytkownika.
     */
    public function getDeletedTasks(): Collection
    {
        $user = Auth::user();

        $query = Task::onlyTrashed();

        if ($user->role === 'admin') {
            return $query
                ->with(['company', 'contact', 'deal'])
                ->orderBy('deleted_at', 'desc')
                ->get();
        }

        if ($user->role === 'manager') {
            $employeeIds = User::query()
                ->where('manager_id', $user->id)
                ->where('role', 'employee')
                ->pluck('id');

            $query->where(function (Builder $query) use (
                $user,
                $employeeIds
            ) {
                $query->where('user_id', $user->id)
                    ->orWhereIn('user_id', $employeeIds);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        return $query
            ->with(['company', 'contact', 'deal'])
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Tworzy zadanie.
     */
    public function create(array $data): Task
    {
        $userId = Auth::id();

        $data['user_id'] = $userId;
        $data['created_by'] = $userId;

        $task = $this->taskRepository->create($data);

        $this->activityService->log(
            $task,
            'created',
            "Task {$task->title} was created."
        );

        return $task;
    }

    /**
     * Aktualizuje dostępne zadanie.
     */
    public function update(int $id, array $data): Task
    {
        $task = $this->accessibleTasks()->find($id);

        if (!$task) {
            abort(404);
        }

        unset($data['user_id'], $data['created_by']);

        $oldValues = $task->only(array_keys($data));

        $task->update($data);
        $task->refresh();

        $this->activityService->log(
            $task,
            'updated',
            "Task {$task->title} was updated.",
            json_encode($oldValues),
            json_encode($data)
        );

        return $task;
    }

    /**
     * Usuwa dostępne zadanie.
     */
    public function delete(int $id): bool
    {
        $task = $this->accessibleTasks()->find($id);

        if (!$task) {
            abort(404);
        }

        $deleted = $task->delete();

        if ($deleted) {
            $this->activityService->log(
                $task,
                'deleted',
                "Task {$task->title} was deleted."
            );
        }

        return (bool) $deleted;
    }

    /**
     * Usuwa wiele dostępnych zadań.
     */
    public function bulkDelete(array $ids): int
    {
        $tasks = $this->accessibleTasks()
            ->whereIn('id', $ids)
            ->get();

        foreach ($tasks as $task) {
            $task->delete();

            $this->activityService->log(
                $task,
                'deleted',
                "Task {$task->title} was deleted."
            );
        }

        return $tasks->count();
    }

    /**
     * Przywraca dostępne usunięte zadanie.
     */
    public function restore(int $id): Task
    {
        $user = Auth::user();

        $query = Task::onlyTrashed();

        if ($user->role === 'admin') {
            // Administrator może przywracać wszystkie zadania.
        } elseif ($user->role === 'manager') {
            $employeeIds = User::query()
                ->where('manager_id', $user->id)
                ->where('role', 'employee')
                ->pluck('id');

            $query->where(function (Builder $query) use (
                $user,
                $employeeIds
            ) {
                $query->where('user_id', $user->id)
                    ->orWhereIn('user_id', $employeeIds);
            });
        } else {
            $query->where('user_id', $user->id);
        }

        $task = $query->find($id);

        if (!$task) {
            abort(404);
        }

        $task->restore();
        $task->refresh();

        $this->activityService->log(
            $task,
            'restored',
            "Task {$task->title} was restored."
        );

        return $task;
    }

    /**
     * Oznacza dostępne zadanie jako ukończone.
     */
    public function complete(int $id): Task
    {
        $task = $this->accessibleTasks()->find($id);

        if (!$task) {
            abort(404);
        }

        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $task->refresh();

        $this->activityService->log(
            $task,
            'completed',
            "Task {$task->title} was completed."
        );

        return $task;
    }
}
