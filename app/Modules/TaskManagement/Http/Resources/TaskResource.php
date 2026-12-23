<?php

namespace App\Modules\TaskManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'start_date' => $this->start_date?->toDateString(),
            'due_date' => $this->due_date?->toDateString(),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'estimated_hours' => $this->estimated_hours,
            'actual_hours' => $this->actual_hours,
            'progress' => $this->progress,
            'project_id' => $this->project_id,
            'parent_task_id' => $this->parent_task_id,
            'assignee' => $this->whenLoaded('assignee', fn () => [
                'id' => $this->assignee->id,
                'name' => $this->assignee->name,
                'email' => $this->assignee->email,
            ]),
            'project' => $this->whenLoaded('project', fn () => [
                'id' => $this->project->id,
                'code' => $this->project->code,
                'name' => $this->project->name,
            ]),
            'subtasks' => TaskResource::collection($this->whenLoaded('subtasks')),
            'tags' => $this->tags,
            'metadata' => $this->metadata,
            'is_recurring' => $this->is_recurring,
            'is_overdue' => $this->due_date && $this->due_date->isPast() && !in_array($this->status, ['done', 'cancelled']),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
