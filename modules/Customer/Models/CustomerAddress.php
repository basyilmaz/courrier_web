<?php

declare(strict_types=1);

namespace Modules\Customer\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerAddress extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'customer_addresses';

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'label',
        'contact_name',
        'phone',
        'city',
        'district',
        'neighborhood',
        'address_line',
        'postal_code',
        'latitude',
        'longitude',
        'is_default',
        'is_pickup_location',
        'is_delivery_location',
        'notes',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'is_pickup_location' => 'boolean',
        'is_delivery_location' => 'boolean',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
