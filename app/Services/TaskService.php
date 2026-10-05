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
        protected TaskRepository $taskRepository,
        protected ActivityService $activityService
    ) {
    }

    public function getUserTasks(): Collection
    {
        return $this->taskRepository
            ->forUser(Auth::id())
            ->with(['company', 'contact', 'deal'])
            ->orderBy('due_date', 'asc')
            ->get();
    }

    public function getUserTasksPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->taskRepository
            ->forUser(Auth::id())
            ->with(['company', 'contact', 'deal'])
            ->orderBy('due_date', 'asc')
            ->paginate($perPage);
    }

    public function getDeletedTasks(): Collection
    {
        return Task::onlyTrashed()
            ->where('user_id', Auth::id())
            ->with(['company', 'contact', 'deal'])
            ->orderBy('deleted_at', 'desc')
            ->get();
    }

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

    public function update(int $id, array $data): Task
    {
        $task = $this->taskRepository
            ->forUser(Auth::id())
            ->find($id);

        if (!$task) {
            abort(404);
        }

        unset($data['user_id'], $data['created_by']);

        $oldValues = $task->only(array_keys($data));

        $task = $this->taskRepository->update($id, $data);

        $this->activityService->log(
            $task,
            'updated',
            "Task {$task->title} was updated.",
            json_encode($oldValues),
            json_encode($data)
        );

        return $task;
    }

    public function delete(int $id): bool
    {
        $task = $this->taskRepository
            ->forUser(Auth::id())
            ->find($id);

        if (!$task) {
            abort(404);
        }

        $deleted = $this->taskRepository->delete($id);

        if ($deleted) {
            $this->activityService->log(
                $task,
                'deleted',
                "Task {$task->title} was deleted."
            );
        }

        return $deleted;
    }

    /**
     * SoftDelete wielu Tasks należących do zalogowanego użytkownika.
     */
    public function bulkDelete(array $ids): int
    {
        $tasks = Task::query()
            ->where('user_id', Auth::id())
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

    public function restore(int $id): Task
    {
        $task = Task::onlyTrashed()
            ->where('user_id', Auth::id())
            ->find($id);

        if (!$task) {
            abort(404);
        }

        $task->restore();

        $task = $task->fresh();

        $this->activityService->log(
            $task,
            'restored',
            "Task {$task->title} was restored."
        );

        return $task;
    }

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

        $task = $task->fresh();

        $this->activityService->log(
            $task,
            'completed',
            "Task {$task->title} was completed."
        );

        return $task;
    }
}
