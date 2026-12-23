<?php

namespace App\Modules\TaskManagement\Models;

use App\Models\User;
use App\Modules\ProjectManagement\Models\Project;
use App\Shared\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasUuids, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'code', 'title', 'description', 'status', 'priority',
        'start_date', 'due_date', 'completed_at',
        'estimated_hours', 'actual_hours', 'progress',
        'project_id', 'parent_task_id', 'assignee_id', 'created_by',
        'tags', 'metadata', 'is_recurring', 'recurrence_rule',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
        'progress' => 'integer',
        'tags' => 'array',
        'metadata' => 'array',
        'is_recurring' => 'boolean',
    ];

    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function parentTask(): BelongsTo { return $this->belongsTo(Task::class, 'parent_task_id'); }
    public function subtasks(): HasMany { return $this->hasMany(Task::class, 'parent_task_id'); }
    public function assignee(): BelongsTo { return $this->belongsTo(User::class, 'assignee_id'); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public function scopeTodo($query) { return $query->where('status', 'todo'); }
    public function scopeInProgress($query) { return $query->where('status', 'in_progress'); }
    public function scopeDone($query) { return $query->where('status', 'done'); }
    public function scopeOverdue($query) {
        return $query->whereNotNull('due_date')
            ->where('due_date', '<', now()->toDateString())
            ->whereNotIn('status', ['done', 'cancelled']);
    }
}
