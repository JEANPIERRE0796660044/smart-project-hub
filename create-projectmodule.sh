#!/usr/bin/env bash
set -e
cd ~/sph

echo "🔧 Kora ProjectManagement module..."

M="app/Modules/ProjectManagement"

cat > "$M/Migrations/2026_01_01_100001_create_projects_table.php" << 'EOF'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('tenant_id')->index();
            $table->string('code');
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('status', ['planning', 'active', 'on_hold', 'completed', 'cancelled'])->default('planning');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->string('currency', 3)->default('RWF');
            $table->uuid('owner_id');
            $table->decimal('carbon_kg_estimated', 12, 2)->nullable();
            $table->boolean('is_public_transparency')->default(false);
            $table->jsonb('location')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_id', 'code']);
            $table->index(['tenant_id', 'status']);
            $table->index(['tenant_id', 'owner_id']);
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
EOF

cat > "$M/Models/Project.php" << 'EOF'
<?php

namespace App\Modules\ProjectManagement\Models;

use App\Models\User;
use App\Shared\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasUuids, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'code', 'name', 'description', 'status',
        'start_date', 'end_date', 'budget', 'currency',
        'owner_id', 'carbon_kg_estimated',
        'is_public_transparency', 'location',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
        'carbon_kg_estimated' => 'decimal:2',
        'is_public_transparency' => 'boolean',
        'location' => 'array',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePublicTransparency($query)
    {
        return $query->where('is_public_transparency', true);
    }
}
EOF

cat > "$M/Http/Controllers/ProjectController.php" << 'EOF'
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
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProjectController extends Controller
{
    public function __construct(private ProjectService $service) {}

    public function index(Request $request): AnonymousResourceCollection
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

        return (new ProjectResource($project))
            ->response()
            ->setStatusCode(201);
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
EOF

cat > "$M/Http/Requests/CreateProjectRequest.php" << 'EOF'
<?php

namespace App\Modules\ProjectManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProjectRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:planning,active,on_hold,completed,cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'currency' => 'in:RWF,USD,EUR,UGX,KES',
            'owner_id' => 'required|uuid|exists:users,id',
            'carbon_kg_estimated' => 'nullable|numeric|min:0',
            'is_public_transparency' => 'boolean',
            'location' => 'nullable|array',
        ];
    }
}
EOF

cat > "$M/Http/Requests/UpdateProjectRequest.php" << 'EOF'
<?php

namespace App\Modules\ProjectManagement\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:planning,active,on_hold,completed,cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'budget' => 'nullable|numeric|min:0',
            'currency' => 'sometimes|in:RWF,USD,EUR,UGX,KES',
            'carbon_kg_estimated' => 'nullable|numeric|min:0',
            'is_public_transparency' => 'boolean',
            'location' => 'nullable|array',
        ];
    }
}
EOF

cat > "$M/Http/Resources/ProjectResource.php" << 'EOF'
<?php

namespace App\Modules\ProjectManagement\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'status' => $this->status,
            'start_date' => $this->start_date?->toDateString(),
            'end_date' => $this->end_date?->toDateString(),
            'budget' => $this->budget,
            'currency' => $this->currency,
            'carbon_kg_estimated' => $this->carbon_kg_estimated,
            'is_public_transparency' => $this->is_public_transparency,
            'location' => $this->location,
            'owner' => $this->whenLoaded('owner', fn () => [
                'id' => $this->owner->id,
                'name' => $this->owner->name,
                'email' => $this->owner->email,
            ]),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
EOF

cat > "$M/Services/ProjectService.php" << 'EOF'
<?php

namespace App\Modules\ProjectManagement\Services;

use App\Models\User;
use App\Modules\ProjectManagement\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProjectService
{
    public function create(array $data, User $user): Project
    {
        return DB::transaction(function () use ($data, $user) {
            $data['tenant_id'] = $user->tenant_id;
            if (empty($data['code'])) {
                $data['code'] = 'PRJ-' . strtoupper(Str::random(6));
            }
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
EOF

cat > "$M/Policies/ProjectPolicy.php" << 'EOF'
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

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->tenant_id === $project->tenant_id
            && ($project->owner_id === $user->id || $user->hasRole('tenant_admin'));
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->tenant_id === $project->tenant_id
            && $user->hasRole('tenant_admin');
    }
}
EOF

cat > "$M/Routes/api.php" << 'EOF'
<?php

use App\Modules\ProjectManagement\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'tenant'])
    ->prefix('projects')
    ->group(function () {
        Route::get('/', [ProjectController::class, 'index']);
        Route::post('/', [ProjectController::class, 'store']);
        Route::get('/{project}', [ProjectController::class, 'show']);
        Route::patch('/{project}', [ProjectController::class, 'update']);
        Route::delete('/{project}', [ProjectController::class, 'destroy']);
    });
EOF

cat > "$M/ModuleServiceProvider.php" << 'EOF'
<?php

namespace App\Modules\ProjectManagement;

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
echo "✅ PROJECTMANAGEMENT MODULE YAKOZWE!"
echo ""
ls "$M/Models/" "$M/Http/Controllers/" "$M/Services/" "$M/Migrations/"