<?php

namespace App\Modules\DocumentManagement\Models;

use App\Shared\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class DocumentFolder extends Model
{
    use HasUuids, SoftDeletes, BelongsToTenant;

    protected $fillable = ['tenant_id', 'name', 'description', 'color'];

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'folder_id');
    }
}