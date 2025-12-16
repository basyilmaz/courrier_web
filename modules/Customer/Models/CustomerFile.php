<?php

declare(strict_types=1);

namespace Modules\Customer\Models;

use App\Models\Concerns\BelongsToTenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerFile extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'customer_files';

    protected $fillable = [
        'tenant_id',
        'customer_id',
        'user_id',
        'original_name',
        'stored_path',
        'mime_type',
        'size',
        'description',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
