<?php

namespace App\Modules\TaskManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\TaskManagement\Http\Requests\CreateTaskRequest;
use App\Modules\TaskManagement\Http\Requests\UpdateTaskRequest;
use App\Modules\TaskManagement\Http\Resources\TaskResource;
use App\Modules\TaskManagement\Models\Task;
use App\Modules\TaskManagement\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function __construct(private TaskService $service) {}

    public function index(Request $request)
    {
        $tasks = Task::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->priority, fn ($q, $p) => $q->where('priority', $p))
            ->when($request->project_id, fn ($q, $pid) => $q->where('project_id', $pid))
            ->when($request->assignee_id, fn ($q, $aid) => $q->where('assignee_id', $aid))
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->overdue, fn ($q) => $q->overdue())
            ->with(['assignee', 'project'])
            ->orderBy('due_date', 'asc')
            ->paginate(30);

        return TaskResource::collection($tasks);
    }

    public function store(CreateTaskRequest $request): JsonResponse
    {
        $task = $this->service->create($request->validated(), $request->user());
        return (new TaskResource($task))->response()->setStatusCode(201);
    }

    public function show(Task $task): TaskResource
    {
        return new TaskResource($task->load(['assignee', 'project', 'subtasks']));
    }

    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task = $this->service->update($task, $request->validated());
        return new TaskResource($task);
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->service->delete($task);
        return response()->json(null, 204);
    }

    public function complete(Task $task): TaskResource
    {
        $task = $this->service->complete($task);
        return new TaskResource($task);
    }
}
