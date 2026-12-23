<?php

namespace App\Modules\Authentication\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required|string',
            'tenant_slug' => 'nullable|string|max:255',
            'device_name' => 'nullable|string|max:100',
        ];
    }
}
