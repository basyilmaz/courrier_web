<?php

declare(strict_types=1);

namespace Modules\Customer\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Customer\Models\CustomerAddress;
use Modules\Customer\Models\CustomerFile;
use Modules\Customer\Models\CustomerNote;

class Customer extends Model
{
    use HasFactory;
    use BelongsToTenant;

    protected $table = 'customers';

    protected $fillable = [
        'tenant_id',
        'type',
        'work_type',
        'first_name',
        'last_name',
        'company_name',
        'contact_name',
        'phone',
        'phone_alt',
        'email',
        'whatsapp_phone',
        'tax_number',
        'tax_number_type',
        'tax_office',
        'e_invoice_enabled',
        'default_payment_method',
        'payment_term_days',
        'credit_limit',
        'is_on_account_allowed',
        'status',
        'risk_level',
        'segment',
        'source',
        'tags',
        'contract_code',
        'contract_start_at',
        'contract_end_at',
        'contract_min_volume',
        'contract_notes',
        'discount_type',
        'discount_value',
        'allow_global_campaigns',
        'allow_custom_campaigns',
        'campaign_group',
        'notes',
        'pricing_tier',
        'pricing_segment',
    ];

    protected $casts = [
        'e_invoice_enabled' => 'boolean',
        'is_on_account_allowed' => 'boolean',
        'allow_global_campaigns' => 'boolean',
        'allow_custom_campaigns' => 'boolean',
        'credit_limit' => 'decimal:2',
        'discount_value' => 'decimal:2',
        'contract_start_at' => 'datetime',
        'contract_end_at' => 'datetime',
        'tags' => 'array',
    ];

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class, 'customer_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(CustomerNote::class, 'customer_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(CustomerFile::class, 'customer_id');
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->type === 'corporate') {
            return (string) ($this->company_name ?? '');
        }

        return trim((string) ($this->first_name ?? '') . ' ' . (string) ($this->last_name ?? ''));
    }
}
