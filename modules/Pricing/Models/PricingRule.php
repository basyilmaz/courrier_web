<?php

declare(strict_types=1);

namespace Modules\Pricing\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Tenant\Models\Tenant;

class PricingRule extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'pricing_rules';

    protected $fillable = [
        'tenant_id',
        'rule_type',
        'name',
        'value_type',
        'amount',
        'currency',
        'min_value',
        'max_value',
        'conditions',
        'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'min_value' => 'decimal:2',
        'max_value' => 'decimal:2',
        'conditions' => 'array',
        'is_active' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
