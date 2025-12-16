<?php

declare(strict_types=1);

namespace Modules\Courier\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Tenant\Models\Tenant;

class Courier extends Model
{
    use HasFactory;

    protected $table = 'couriers';

    protected $fillable = [
        'code',
        'first_name',
        'last_name',
        'phone',
        'phone_alt',
        'email',
        'vehicle_type',
        'vehicle_plate',
        'employment_type',
        'contract_type',
        'status',
        'workflow_state',
        'is_online',
        'last_online_at',
        'active_task_count',
        'rating',
        'total_deliveries',
        'total_distance_km',
        'base_fee',
        'per_delivery_fee',
        'per_km_fee',
        'payment_config',
        'last_latitude',
        'last_longitude',
        'last_location_at',
        'notes',
    ];

    protected $casts = [
        'is_online' => 'boolean',
        'last_online_at' => 'datetime',
        'last_location_at' => 'datetime',
        'rating' => 'decimal:2',
        'total_distance_km' => 'decimal:2',
        'base_fee' => 'decimal:2',
        'per_delivery_fee' => 'decimal:2',
        'per_km_fee' => 'decimal:2',
        'payment_config' => 'array',
    ];

    public function tenants(): BelongsToMany
    {
        return $this->belongsToMany(
            Tenant::class,
            'courier_tenant',
            'courier_id',
            'tenant_id'
        )->withPivot(['status', 'is_primary', 'alias'])
            ->withTimestamps();
    }

    public function locations(): HasMany
    {
        return $this->hasMany(CourierLocation::class, 'courier_id');
    }

    public function getDisplayNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }
}
