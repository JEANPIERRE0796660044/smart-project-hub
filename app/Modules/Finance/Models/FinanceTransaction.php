<?php

namespace App\Modules\Finance\Models;

use App\Models\User;
use App\Modules\ProjectManagement\Models\Project;
use App\Shared\Tenancy\BelongsToTenant;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceTransaction extends Model
{
    use HasUuids, SoftDeletes, BelongsToTenant;

    protected $fillable = [
        'tenant_id', 'tenant_id', 'tenant_id', 'tenant_id', 'category_id', 'type', 'code', 'amount', 'currency',
        'description', 'transaction_date', 'reference', 'payment_method',
        'project_id', 'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function category(): BelongsTo { return $this->belongsTo(FinanceCategory::class, 'category_id'); }
    public function project(): BelongsTo { return $this->belongsTo(Project::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }

    public function scopeIncome($query) { return $query->where('type', 'income'); }
    public function scopeExpense($query) { return $query->where('type', 'expense'); }
}
