<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Resources\ActivityResource;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\ActivityService;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $taskService,
        protected ActivityService $activityService
    ) {
    }

    /**
     * Lista tasków zalogowanego użytkownika.
     */
    public function index(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Task::class);

        return TaskResource::collection(
            $this->taskService->getUserTasks()
        );
    }

    /**
     * Lista usuniętych tasków zalogowanego użytkownika.
     */
    public function deleted(): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Task::class);

        return TaskResource::collection(
            $this->taskService->getDeletedTasks()
        );
    }

    /**
     * Utworzenie nowego taska.
     */
    public function store(StoreTaskRequest $request): TaskResource
    {
        Gate::authorize('create', Task::class);

        $task = $this->taskService->create(
            $request->validated()
        );

        $task->load([
            'company',
            'contact',
            'deal',
        ]);

        return new TaskResource($task);
    }

    /**
     * Wyświetlenie pojedynczego taska.
     */
    public function show(int $id): TaskResource
    {
        $task = Task::findOrFail($id);

        Gate::authorize('view', $task);

        $task->load([
            'company',
            'contact',
            'deal',
        ]);

        return new TaskResource($task);
    }

    /**
     * Historia aktywności konkretnego taska.
     */
    public function activities(int $id): JsonResponse
    {
        $task = Task::findOrFail($id);

        Gate::authorize('view', $task);

        $activities = $this->activityService
            ->getActivitiesForSubject($task);

        return response()->json([
            'data' => ActivityResource::collection($activities),
        ]);
    }

    /**
     * Aktualizacja taska.
     */
    public function update(
        StoreTaskRequest $request,
        int $id
    ): TaskResource {
        $task = Task::findOrFail($id);

        Gate::authorize('update', $task);

        $task = $this->taskService->update(
            $id,
            $request->validated()
        );

        $task->load([
            'company',
            'contact',
            'deal',
        ]);

        return new TaskResource($task);
    }

    /**
     * Usunięcie taska.
     */
    public function destroy(int $id): JsonResponse
    {
        $task = Task::findOrFail($id);

        Gate::authorize('delete', $task);

        $this->taskService->delete($id);

        return response()->json([
            'message' => 'Task został usunięty.',
        ]);
    }

    /**
     * Masowe usunięcie tasków.
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        Gate::authorize('bulkDelete', Task::class);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $deletedCount = $this->taskService->bulkDelete(
            $validated['ids']
        );

        return response()->json([
            'message' => "Usunięto {$deletedCount} tasków.",
            'deleted_count' => $deletedCount,
        ]);
    }

    /**
     * Przywrócenie usuniętego taska.
     * TODO: dodać opcję permanentnego usuwania danych.
     */
    public function restore(int $id): TaskResource
    {
        $task = Task::onlyTrashed()->findOrFail($id);

        Gate::authorize('restore', $task);

        $task = $this->taskService->restore($id);

        $task->load([
            'company',
            'contact',
            'deal',
        ]);

        return new TaskResource($task);
    }

    /**
     * Oznaczenie taska jako wykonany.
     */
    public function complete(int $id): TaskResource
    {
        $task = Task::findOrFail($id);

        Gate::authorize('update', $task);

        $task = $this->taskService->complete($id);

        $task->load([
            'company',
            'contact',
            'deal',
        ]);

        return new TaskResource($task);
    }
}
