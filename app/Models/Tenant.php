<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model {
    use HasUuids, SoftDeletes;
    protected $fillable = [
        'name','slug','country','default_language','default_currency',
        'industry','status','settings','is_sme','national_id','tin_number',
        'mobile_money_provider','mobile_money_number','carbon_budget_kg'
    ];
    protected $casts = ['settings' => 'array','is_sme' => 'boolean','carbon_budget_kg' => 'decimal:2'];
    public function users(): HasMany { return $this->hasMany(User::class); }
    public function isActive(): bool { return in_array($this->status, ['trial','active']); }
}
