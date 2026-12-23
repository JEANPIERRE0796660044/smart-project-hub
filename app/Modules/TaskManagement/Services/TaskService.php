<?php

namespace App\Modules\TaskManagement\Services;

use App\Models\User;
use App\Modules\TaskManagement\Models\Task;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TaskService
{
    public function create(array $data, User $user): Task
    {
        return DB::transaction(function () use ($data, $user) {
            $data['tenant_id'] = $user->tenant_id;
            $data['created_by'] = $user->id;
            if (empty($data['code'])) {
                $data['code'] = 'TSK-' . strtoupper(Str::random(6));
            }
            return Task::create($data)->fresh();
        });
    }

    public function update(Task $task, array $data): Task
    {
        return DB::transaction(function () use ($task, $data) {
            if (($data['status'] ?? null) === 'done' && $task->status !== 'done') {
                $data['completed_at'] = now();
                $data['progress'] = 100;
            }
            $task->update($data);
            return $task->fresh();
        });
    }

    public function complete(Task $task): Task
    {
        return DB::transaction(function () use ($task) {
            $task->update([
                'status' => 'done',
                'progress' => 100,
                'completed_at' => now(),
            ]);
            return $task->fresh();
        });
    }

    public function delete(Task $task): void
    {
        DB::transaction(fn () => $task->delete());
    }
}
