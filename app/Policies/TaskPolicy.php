<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /** Hanya tugas pribadi (tanpa kelompok) milik pembuatnya. */
    private function ownsPersonal(User $user, Task $task): bool
    {
        return $task->group_id === null && (int) $task->created_by === (int) $user->id;
    }

    public function update(User $user, Task $task): bool
    {
        return $this->ownsPersonal($user, $task);
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->ownsPersonal($user, $task);
    }
}