<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Czy użytkownik może przeglądać listę tasków.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Czy użytkownik może wyświetlić task.
     */
    public function view(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task);
    }

    /**
     * Czy użytkownik może utworzyć task.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Czy użytkownik może aktualizować task.
     */
    public function update(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task);
    }

    /**
     * Czy użytkownik może usunąć task.
     */
    public function delete(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task);
    }

    /**
     * Czy użytkownik może masowo usuwać taski.
     */
    public function bulkDelete(User $user): bool
    {
        return true;
    }

    /**
     * Czy użytkownik może przywrócić usunięty task.
     */
    public function restore(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task);
    }

    /**
     * Sprawdza dostęp użytkownika do zadania.
     */
    private function hasAccessToTask(User $user, Task $task): bool
    {
        // Admin ma dostęp do wszystkich zadań.
        if ($user->isAdmin()) {
            return true;
        }

        // Właściciel zadania ma do niego dostęp.
        if ($user->id === $task->user_id) {
            return true;
        }

        // Manager ma dostęp do zadań swoich pracowników.
        if ($user->isManager()) {
            return $user->employees()
                ->where('role', 'employee')
                ->whereHas('tasks', function ($query) use ($task) {
                    $query->where('tasks.id', $task->id);
                })
                ->exists();
        }

        return false;
    }
}
