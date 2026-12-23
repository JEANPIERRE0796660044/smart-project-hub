<?php

namespace App\Modules\Authentication\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'preferred_language' => 'nullable|in:en,fr,rw',
            'tenant_name' => 'required|string|max:255',
            'country' => 'nullable|string|size:2',
            'default_language' => 'nullable|in:en,fr,rw',
            'default_currency' => 'nullable|string|size:3',
            'industry' => 'nullable|string|max:100',
        ];
    }
}
