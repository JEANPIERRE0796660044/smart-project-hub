#!/usr/bin/env bash
set -e
cd ~/sph

cat > composer.json << 'EOF'
{
    "name": "sph/smart-project-hub",
    "type": "project",
    "require": {
        "php": "^8.3",
        "laravel/framework": "^12.0",
        "laravel/sanctum": "^4.0",
        "spatie/laravel-permission": "^6.0",
        "spatie/laravel-activitylog": "^4.8",
        "predis/predis": "^2.2"
    },
    "require-dev": {
        "fakerphp/faker": "^1.23",
        "laravel/pint": "^1.17",
        "mockery/mockery": "^1.6",
        "nunomaduro/collision": "^8.5",
        "phpunit/phpunit": "^11.4"
    },
    "autoload": {
        "psr-4": {
            "App\\": "app/",
            "Database\\Factories\\": "database/factories/",
            "Database\\Seeders\\": "database/seeders/"
        }
    },
    "autoload-dev": { "psr-4": { "Tests\\": "tests/" } },
    "minimum-stability": "stable",
    "prefer-stable": true
}
EOF

cat > artisan << 'EOF'
#!/usr/bin/env php
<?php
use Symfony\Component\Console\Input\ArgvInput;
define('LARAVEL_START', microtime(true));
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
exit($app->handleCommand(new ArgvInput));
EOF
chmod +x artisan

cat > bootstrap/app.php << 'EOF'
<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias(['tenant' => \App\Http\Middleware\ResolveTenant::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {})->create();
EOF

cat > bootstrap/providers.php << 'EOF'
<?php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\ModuleServiceProvider::class,
];
EOF

cat > public/index.php << 'EOF'
<?php
use Illuminate\Http\Request;
define('LARAVEL_START', microtime(true));
require __DIR__.'/../vendor/autoload.php';
(require_once __DIR__.'/../bootstrap/app.php')->handleRequest(Request::capture());
EOF

cat > app/Providers/AppServiceProvider.php << 'EOF'
<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {}
    public function boot(): void {}
}
EOF

cat > app/Providers/ModuleServiceProvider.php << 'EOF'
<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
class ModuleServiceProvider extends ServiceProvider {
    public function register(): void {
        $path = app_path('Modules');
        if (!is_dir($path)) return;
        foreach (glob($path . '/*/ModuleServiceProvider.php') as $file) {
            $name = basename(dirname($file));
            $class = "App\\Modules\\{$name}\\ModuleServiceProvider";
            if (class_exists($class)) $this->app->register($class);
        }
    }
}
EOF

cat > app/Models/User.php << 'EOF'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    protected $fillable = [
        'tenant_id','name','email','password','phone',
        'national_id','preferred_language','verification_status','mfa_enabled'
    ];
    protected $hidden = ['password','remember_token'];
    protected $casts = [
        'email_verified_at' => 'datetime',
        'mfa_enabled' => 'boolean',
        'password' => 'hashed',
    ];
    public function tenant(): BelongsTo { return $this->belongsTo(Tenant::class); }
}
EOF

cat > app/Models/Tenant.php << 'EOF'
<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model {
    use HasUuids, SoftDeletes;
    protected $fillable = [
        'name','slug','country','default_language','default_currency',
        'industry','status','settings','is_sme','national_id','tin_number',
        'mobile_money_provider','mobile_money_number','carbon_budget_kg'
    ];
    protected $casts = ['settings' => 'array','is_sme' => 'boolean','carbon_budget_kg' => 'decimal:2'];
    public function users(): HasMany { return $this->hasMany(User::class); }
    public function isActive(): bool { return in_array($this->status, ['trial','active']); }
}
EOF

cat > app/Shared/Tenancy/BelongsToTenant.php << 'EOF'
<?php
namespace App\Shared\Tenancy;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant {
    protected static function bootBelongsToTenant(): void {
        static::creating(function ($model) {
            if (app()->bound('tenant') && empty($model->tenant_id)) {
                $model->tenant_id = app('tenant')->id;
            }
        });
        static::addGlobalScope('tenant', function (Builder $query) {
            if (app()->bound('tenant')) {
                $query->where($query->getModel()->getTable().'.tenant_id', app('tenant')->id);
            }
        });
    }
    public function tenant(): BelongsTo { return $this->belongsTo(Tenant::class); }
}
EOF

cat > app/Http/Middleware/ResolveTenant.php << 'EOF'
<?php
namespace App\Http\Middleware;
use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant {
    public function handle(Request $request, Closure $next): Response {
        $user = $request->user();
        if (!$user || !$user->tenant_id) return $next($request);
        $tenant = Tenant::find($user->tenant_id);
        abort_if(!$tenant, 403, 'Tenant not found');
        abort_if(!$tenant->isActive(), 403, 'Tenant is '.$tenant->status);
        app()->instance('tenant', $tenant);
        app()->setLocale($user->preferred_language ?? $tenant->default_language ?? 'rw');
        return $next($request);
    }
}
EOF

cat > database/migrations/2026_01_01_000001_create_tenants_table.php << 'EOF'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tenants', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('country', 2)->default('RW');
            $table->string('default_language', 5)->default('rw');
            $table->string('default_currency', 3)->default('RWF');
            $table->string('industry')->nullable();
            $table->enum('status', ['trial','active','suspended','cancelled'])->default('trial');
            $table->jsonb('settings')->default('{}');
            $table->boolean('is_sme')->default(true);
            $table->string('national_id')->nullable();
            $table->string('tin_number')->nullable();
            $table->string('mobile_money_provider')->nullable();
            $table->string('mobile_money_number')->nullable();
            $table->decimal('carbon_budget_kg', 12, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void { Schema::dropIfExists('tenants'); }
};
EOF

cat > database/migrations/2026_01_01_000002_create_users_table.php << 'EOF'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->uuid('tenant_id')->nullable();
            $table->string('name');
            $table->string('email');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone', 20)->nullable();
            $table->string('national_id')->nullable();
            $table->string('preferred_language', 5)->default('rw');
            $table->enum('verification_status', ['unverified','pending','verified'])->default('unverified');
            $table->boolean('mfa_enabled')->default(false);
            $table->rememberToken();
            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('tenants')->restrictOnDelete();
            $table->unique(['tenant_id','email']);
            $table->index(['tenant_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('users'); }
};
EOF

cat > routes/web.php << 'EOF'
<?php
use Illuminate\Support\Facades\Route;
Route::get('/', fn () => response()->json(['service' => 'SPH', 'status' => 'ok']));
EOF

cat > routes/api.php << 'EOF'
<?php
use Illuminate\Support\Facades\Route;
Route::prefix('v1')->group(function () {
    Route::get('/health', fn () => ['status' => 'ok', 'service' => 'sph-api']);
});
EOF

cat > routes/console.php << 'EOF'
<?php
use Illuminate\Support\Facades\Schedule;
EOF

cat > .env.example << 'EOF'
APP_NAME=SPH
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_TIMEZONE=Africa/Kigali
APP_URL=http://localhost
APP_LOCALE=rw
APP_FALLBACK_LOCALE=en
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sph
DB_USERNAME=sph
DB_PASSWORD=sph_dev
CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
EOF

cat > .gitignore << 'EOF'
/node_modules
/vendor
.env
.env.backup
.phpunit.result.cache
/.idea
/.vscode
.DS_Store
EOF

cat > README.md << 'EOF'
# SPH — Smart Project Hub
Multi-tenant SaaS: ERP (45 modules) + Entertainment Hub.
## Stack
- Laravel 12 (PHP 8.3+)
- PostgreSQL 16 + Redis 7
## Multi-tenancy
- `BelongsToTenant` trait
- `ResolveTenant` middleware
EOF

echo ""
echo "✅ FOUNDATION FILES ZAKOZWE!"