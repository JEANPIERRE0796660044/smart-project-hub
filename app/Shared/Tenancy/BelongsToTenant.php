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
