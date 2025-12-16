<?php

declare(strict_types=1);

namespace Modules\Shipment\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Courier\Models\Courier;
use Modules\Customer\Models\Customer;

class Shipment extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'shipments';

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'reference',
        'external_reference',
        'status',
        'is_return',
        'origin_contact_name',
        'origin_contact_phone',
        'origin_address',
        'destination_contact_name',
        'destination_contact_phone',
        'destination_address',
        'estimated_price',
        'currency',
        'current_courier_id',
        'requested_pickup_at',
        'requested_delivery_at',
        'notes',
        'metadata',
        'weight_kg',
        'volume_dm3',
        'item_count',
        'campaign_code',
    ];

    protected $casts = [
        'is_return' => 'boolean',
        'estimated_price' => 'decimal:2',
        'requested_pickup_at' => 'datetime',
        'requested_delivery_at' => 'datetime',
        'metadata' => 'array',
        'final_price' => 'decimal:2',
        'pricing_breakdown' => 'array',
        'last_priced_at' => 'datetime',
        'weight_kg' => 'decimal:3',
        'volume_dm3' => 'decimal:3',
        'item_count' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function currentCourier(): BelongsTo
    {
        return $this->belongsTo(Courier::class, 'current_courier_id');
    }

    public function legs(): HasMany
    {
        return $this->hasMany(ShipmentLeg::class, 'shipment_id')->orderBy('sequence');
    }

    public function courierHistory(): HasMany
    {
        return $this->hasMany(ShipmentCourierHistory::class, 'shipment_id')->latest();
    }

    public function getDisplayReferenceAttribute(): string
    {
        return $this->reference ?? ('SHP-' . $this->id);
    }
}
