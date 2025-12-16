<?php

declare(strict_types=1);

namespace App\Support\Tenancy;

use Modules\Tenant\Models\Tenant;

class TenantContext
{
    protected static ?Tenant $tenant = null;

    public static function setTenant(?Tenant $tenant): void
    {
        self::$tenant = $tenant;
    }

    public static function getTenant(): ?Tenant
    {
        return self::$tenant;
    }

    public static function forgetTenant(): void
    {
        self::$tenant = null;
    }
}