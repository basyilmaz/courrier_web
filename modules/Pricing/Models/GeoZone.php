<?php

declare(strict_types=1);

namespace Modules\Pricing\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Tenant\Models\Tenant;

class GeoZone extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'geo_zones';

    protected $fillable = [
        'tenant_id',
        'country_code',
        'city',
        'name',
        'code',
        'definition',
        'is_active',
    ];

    protected $casts = [
        'definition' => 'array',
        'is_active' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
