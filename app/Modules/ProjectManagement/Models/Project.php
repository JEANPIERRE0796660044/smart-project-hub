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
}
