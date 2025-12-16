<?php

declare(strict_types=1);

namespace Modules\Shipment\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Courier\Models\Courier;

class ShipmentLeg extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'shipment_legs';

    protected $fillable = [
        'tenant_id',
        'shipment_id',
        'sequence',
        'from_type',
        'to_type',
        'from_description',
        'to_description',
        'status',
        'courier_id',
        'planned_pickup_at',
        'planned_delivery_at',
        'actual_pickup_at',
        'actual_delivery_at',
    ];

    protected $casts = [
        'planned_pickup_at' => 'datetime',
        'planned_delivery_at' => 'datetime',
        'actual_pickup_at' => 'datetime',
        'actual_delivery_at' => 'datetime',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(Courier::class, 'courier_id');
    }
}
