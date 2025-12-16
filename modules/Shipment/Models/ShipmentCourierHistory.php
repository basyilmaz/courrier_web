<?php

declare(strict_types=1);

namespace Modules\Shipment\Models;

use App\Models\Concerns\BelongsToTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Courier\Models\Courier;

class ShipmentCourierHistory extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'shipment_courier_history';

    protected $fillable = [
        'tenant_id',
        'shipment_id',
        'from_courier_id',
        'to_courier_id',
        'changed_by_user_id',
        'reason',
    ];

    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }

    public function fromCourier(): BelongsTo
    {
        return $this->belongsTo(Courier::class, 'from_courier_id');
    }

    public function toCourier(): BelongsTo
    {
        return $this->belongsTo(Courier::class, 'to_courier_id');
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
