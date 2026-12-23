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
