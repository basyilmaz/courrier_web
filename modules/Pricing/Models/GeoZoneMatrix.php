<?php

declare(strict_types=1);

namespace Modules\Pricing\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeoZoneMatrix extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'geo_zone_matrices';

    protected $fillable = [
        'tenant_id',
        'from_zone_id',
        'to_zone_id',
        'distance_km',
        'base_price',
        'per_km_price',
        'currency',
        'is_active',
    ];

    protected $casts = [
        'distance_km' => 'decimal:2',
        'base_price' => 'decimal:2',
        'per_km_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function fromZone(): BelongsTo
    {
        return $this->belongsTo(GeoZone::class, 'from_zone_id');
    }

    public function toZone(): BelongsTo
    {
        return $this->belongsTo(GeoZone::class, 'to_zone_id');
    }
}
