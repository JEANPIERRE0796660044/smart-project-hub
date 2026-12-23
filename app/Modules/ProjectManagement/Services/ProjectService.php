<?php

namespace App\Modules\ProjectManagement\Services;

use App\Models\User;
use App\Modules\ProjectManagement\Models\Project;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    public function create(array $data, User $user): Project
    {
        return DB::transaction(function () use ($data, $user) {
            $data['tenant_id'] = $user->tenant_id;
            return Project::create($data)->fresh();
        });
    }

    public function update(Project $project, array $data): Project
    {
        return DB::transaction(function () use ($project, $data) {
            $project->update($data);
            return $project->fresh();
        });
    }

    public function delete(Project $project): void
    {
        DB::transaction(fn () => $project->delete());
    }
}
