<?php

namespace App\Modules\HumanResources\Models;

use App\Shared\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasUuids, SoftDeletes, BelongsToTenant;

    protected $fillable = ['tenant_id', 'name', 'code', 'description', 'manager_id'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}