<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class TaskService
{
    public function __construct(
        protected TaskRepository $taskRepository
    ) {
    }

    /**
     * Pobiera taski zalogowanego użytkownika.
     */
    public function getUserTasks(): Collection
    {
        return $this->taskRepository
            ->forUser(Auth::id())
            ->with([
                'company',
                'contact',
                'deal',
            ])
            ->orderBy('due_date', 'asc')
            ->get();
    }

    /**
     * Pobiera paginowane taski zalogowanego użytkownika.
     */
    public function getUserTasksPaginated(
        int $perPage = 15
    ): LengthAwarePaginator {
        return $this->taskRepository
            ->forUser(Auth::id())
            ->with([
                'company',
                'contact',
                'deal',
            ])
            ->orderBy('due_date', 'asc')
            ->paginate($perPage);
    }

    /**
     * Pobiera usunięte taski zalogowanego użytkownika.
     */
    public function getDeletedTasks(): Collection
    {
        return Task::onlyTrashed()
            ->where('user_id', Auth::id())
            ->with([
                'company',
                'contact',
                'deal',
            ])
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

    /**
     * Tworzy taska dla zalogowanego użytkownika.
     */
    public function create(array $data): Task
    {
        $userId = Auth::id();

        $data['user_id'] = $userId;
        $data['created_by'] = $userId;

        return $this->taskRepository->create($data);
    }

    /**
     * Aktualizuje taska należącego do zalogowanego użytkownika.
     */
    public function update(int $id, array $data): Task
    {
        $task = $this->taskRepository
            ->forUser(Auth::id())
            ->find($id);

        if (!$task) {
            abort(404);
        }

        unset($data['user_id'], $data['created_by']);

        return $this->taskRepository->update($id, $data);
    }

    /**
     * Usuwa taska należącego do zalogowanego użytkownika.
     */
    public function delete(int $id): bool
    {
        $task = $this->taskRepository
            ->forUser(Auth::id())
            ->find($id);

        if (!$task) {
            abort(404);
        }

        return $this->taskRepository->delete($id);
    }

    /**
     * Przywraca usuniętego taska należącego do zalogowanego użytkownika.
     */
    public function restore(int $id): Task
    {
        $task = Task::onlyTrashed()
            ->where('user_id', Auth::id())
            ->find($id);

        if (!$task) {
            abort(404);
        }

        $task->restore();

        return $task->fresh();
    }

    /**
     * Oznacza task jako wykonany.
     */
    public function complete(int $id): Task
    {
        $task = $this->taskRepository
            ->forUser(Auth::id())
            ->find($id);

        if (!$task) {
            abort(404);
        }

        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return $task->fresh();
    }
}
