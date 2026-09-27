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
        return $user->id === $task->user_id;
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
        return $user->id === $task->user_id;
    }

    /**
     * Czy użytkownik może usunąć task.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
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
        return $user->id === $task->user_id;
    }
}
