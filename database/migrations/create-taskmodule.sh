#!/usr/bin/env bash
set -e
cd ~/sph

echo "🔧 Kora TaskManagement module..."

M="app/Modules/TaskManagement"

cat > "$M/Migrations/2026_01_01_110001_create_tasks_table.php" << 'EOF'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->uuid('project_id')->index();
            $table->uuid('parent_task_id')->nullable()->index();
            $table->string('code');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['todo', 'in_progress', 'review', 'blocked', 'done', 'cancelled'])->default('todo');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('estimated_hours', 8, 2)->nullable();
            $table->decimal('actual_hours', 8, 2)->nullable();
            $table->integer('progress')->default(0);
            $table->uuid('assignee_id')->nullable()->index();
            $table->uuid('created_by')->nullable();
            $table->jsonb('tags')->nullable();
            $table->jsonb('metadata')->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_rule')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'code']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'assignee_id']);
            $table->index(['tenant_id', 'project_id', 'status']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
EOF

cat > "$M/Models/Task.php" << 'EOF'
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
EOF

cat > "$M/Http/Controllers/TaskController.php" << 'EOF'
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
EOF

cat > "$M/Http/Requests/CreateTaskRequest.php" << 'EOF'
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
EOF

cat > "$M/Http/Requests/UpdateTaskRequest.php" << 'EOF'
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
EOF

cat > "$M/Http/Resources/TaskResource.php" << 'EOF'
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
            'is_overdue' => $this->due_date
                && $this->due_date->isPast()
                && !in_array($this->status, ['done', 'cancelled']),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
EOF

cat > "$M/Services/TaskService.php" << 'EOF'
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
EOF

cat > "$M/Policies/TaskPolicy.php" << 'EOF'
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
        return $user->tenant_id === $task->tenant_id;
    }
    public function delete(User $user, Task $task): bool
    {
        return $user->tenant_id === $task->tenant_id;
    }
}
EOF

cat > "$M/Routes/api.php" << 'EOF'
<?php

use App\Modules\TaskManagement\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'tenant'])
    ->prefix('tasks')
    ->group(function () {
        Route::get('/', [TaskController::class, 'index']);
        Route::post('/', [TaskController::class, 'store']);
        Route::get('/{task}', [TaskController::class, 'show']);
        Route::patch('/{task}', [TaskController::class, 'update']);
        Route::delete('/{task}', [TaskController::class, 'destroy']);
        Route::post('/{task}/complete', [TaskController::class, 'complete']);
    });
EOF

cat > "$M/ModuleServiceProvider.php" << 'EOF'
<?php

namespace App\Modules\TaskManagement;

use Illuminate\Support\ServiceProvider;

class ModuleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/Migrations');
        $this->loadRoutesFrom(__DIR__.'/Routes/api.php');
    }
}
EOF

echo ""
echo "✅ TASKMANAGEMENT MODULE YAKOZWE!"
echo ""
ls "$M/Models/" "$M/Http/Controllers/" "$M/Services/" "$M/Migrations/"