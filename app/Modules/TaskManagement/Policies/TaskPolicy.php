<?php

namespace App\Modules\TaskManagement\Policies;

use App\Models\User;
use App\Modules\TaskManagement\Models\Task;

class TaskPolicy
{
    public function viewAny(User $user): bool { return true; }
    public function view(User $user, Task $task): bool { return $user->tenant_id === $task->tenant_id; }
    public function create(User $user): bool { return true; }
    public function update(User $user, Task $task): bool
    {
        return $user->tenant_id === $task->tenant_id
            && ($task->assignee_id === $user->id
                || $task->created_by === $user->id
                || $user->hasRole('tenant_admin'));
    }
    public function delete(User $user, Task $task): bool
    {
        return $user->tenant_id === $task->tenant_id
            && ($task->created_by === $user->id || $user->hasRole('tenant_admin'));
    }
}
