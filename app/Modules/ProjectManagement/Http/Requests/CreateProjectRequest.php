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
            'owner_id' => 'required|integer|exists:users,id',
            'carbon_kg_estimated' => 'nullable|numeric|min:0',
            'is_public_transparency' => 'boolean',
            'location' => 'nullable|array',
        ];
    }
}
