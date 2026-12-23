<?php

namespace App\Modules\ProjectManagement\Policies;

use App\Models\User;
use App\Modules\ProjectManagement\Models\Project;

class ProjectPolicy
{
    public function viewAny(User $user): bool { return true; }

    public function view(User $user, Project $project): bool
    {
        return $user->tenant_id === $project->tenant_id;
    }

    public function create(User $user): bool { return true; }

    public function update(User $user, Project $project): bool
    {
        return $user->tenant_id === $project->tenant_id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->tenant_id === $project->tenant_id;
    }
}
