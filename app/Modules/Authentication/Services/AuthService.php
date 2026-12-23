<?php

namespace App\Modules\Authentication\Services;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data) {
            $tenant = Tenant::create([
                'name' => $data['tenant_name'],
                'slug' => $this->uniqueSlug($data['tenant_name']),
                'country' => $data['country'] ?? 'RW',
                'default_language' => $data['default_language'] ?? 'rw',
                'default_currency' => $data['default_currency'] ?? 'RWF',
                'industry' => $data['industry'] ?? null,
                'status' => 'trial',
            ]);

            $user = User::create([
                'tenant_id' => $tenant->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'] ?? null,
                'preferred_language' => $data['preferred_language'] ?? $tenant->default_language,
                'verification_status' => 'unverified',
            ]);

            try {
                if (\Spatie\Permission\Models\Role::where('name', 'tenant_admin')->exists()) {
                    $user->assignRole('tenant_admin');
                }
            } catch (\Throwable $e) {
                // roles table may not exist yet - skip
            }

            $token = $user->createToken('auth-token')->plainTextToken;

            return [
                'user' => $user,
                'tenant' => $tenant,
                'token' => $token,
            ];
        });
    }

    public function login(array $data): array
    {
        $query = User::where('email', $data['email']);

        if (!empty($data['tenant_slug'])) {
            $tenant = Tenant::where('slug', $data['tenant_slug'])->first();
            if (!$tenant) {
                throw ValidationException::withMessages([
                    'tenant_slug' => ['Tenant not found.'],
                ]);
            }
            $query->where('tenant_id', $tenant->id);
        }

        $users = $query->get();

        if ($users->isEmpty()) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        if ($users->count() > 1) {
            throw ValidationException::withMessages([
                'tenant_slug' => ['Multiple accounts found for this email. Please provide tenant_slug.'],
            ]);
        }

        $user = $users->first();

        if (!Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials.'],
            ]);
        }

        $deviceName = $data['device_name'] ?? 'auth-token';
        $token = $user->createToken($deviceName)->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'tenant';
        $slug = $base;
        $i = 1;

        while (Tenant::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
