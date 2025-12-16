<?php

declare(strict_types=1);

namespace Modules\Pricing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Shipment\Models\Shipment;

class PricingLog extends Model
{
    use HasFactory;

    protected $table = 'pricing_logs';

    protected $fillable = [
        'tenant_id',
        'shipment_id',
        'computed_price',
        'currency',
        'breakdown',
        'computed_at',
    ];

    protected $casts = [
        'computed_price' => 'decimal:2',
        'breakdown' => 'array',
        'computed_at' => 'datetime',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }
}
