<?php

namespace App\Modules\TaskManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:todo,in_progress,review,blocked,done,cancelled',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'actual_hours' => 'nullable|numeric|min:0',
            'progress' => 'integer|min:0|max:100',
            'assignee_id' => 'nullable|uuid|exists:users,id',
            'tags' => 'nullable|array',
            'metadata' => 'nullable|array',
            'is_recurring' => 'boolean',
            'recurrence_rule' => 'nullable|string|max:255',
        ];
    }
}
