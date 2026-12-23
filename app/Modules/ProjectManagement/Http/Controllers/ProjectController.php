<?php

namespace App\Modules\ProjectManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\ProjectManagement\Http\Requests\CreateProjectRequest;
use App\Modules\ProjectManagement\Http\Requests\UpdateProjectRequest;
use App\Modules\ProjectManagement\Http\Resources\ProjectResource;
use App\Modules\ProjectManagement\Models\Project;
use App\Modules\ProjectManagement\Services\ProjectService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $service) {}

    public function index(Request $request)
    {
        $projects = Project::query()
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->with('owner')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return ProjectResource::collection($projects);
    }

    public function store(CreateProjectRequest $request): JsonResponse
    {
        $project = $this->service->create($request->validated(), $request->user());
        return (new ProjectResource($project))->response()->setStatusCode(201);
    }

    public function show(Project $project): ProjectResource
    {
        return new ProjectResource($project->load('owner'));
    }

    public function update(UpdateProjectRequest $request, Project $project): ProjectResource
    {
        $project = $this->service->update($project, $request->validated());
        return new ProjectResource($project);
    }

    public function destroy(Project $project): JsonResponse
    {
        $this->service->delete($project);
        return response()->json(null, 204);
    }
}
