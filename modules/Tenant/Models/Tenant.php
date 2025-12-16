<?php

declare(strict_types=1);

namespace Modules\Tenant\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tenant extends Model
{
    use HasFactory;

    protected $table = 'tenants';

    protected $fillable = [
        'name',
        'slug',
        'code',
        'status',
        'plan',
        'trial_ends_at',
        'domain',
    ];

    protected $casts = [
        'trial_ends_at' => 'datetime',
    ];

    public function tenantNotes(): HasMany
    {
        return $this->hasMany(TenantNote::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'tenant_user')
            ->withPivot('role')
            ->withTimestamps();
    }
}
