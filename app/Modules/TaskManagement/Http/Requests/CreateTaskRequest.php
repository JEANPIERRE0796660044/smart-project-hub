<?php

namespace App\Modules\TaskManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'project_id' => 'required|uuid|exists:projects,id',
            'parent_task_id' => 'nullable|uuid|exists:tasks,id',
            'code' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:todo,in_progress,review,blocked,done,cancelled',
            'priority' => 'in:low,medium,high,urgent',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'progress' => 'integer|min:0|max:100',
            'assignee_id' => 'nullable|uuid|exists:users,id',
            'tags' => 'nullable|array',
            'metadata' => 'nullable|array',
            'is_recurring' => 'boolean',
            'recurrence_rule' => 'nullable|string|max:255',
        ];
    }
}
