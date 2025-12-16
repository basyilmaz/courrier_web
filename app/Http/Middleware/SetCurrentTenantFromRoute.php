<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Modules\Tenant\Models\Tenant;
use Symfony\Component\HttpFoundation\Response;

class SetCurrentTenantFromRoute
{
    /**
     * Route'dan gelen tenant parametresini TenantContext'e set eder.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenantParam = $request->route('tenant');

        if ($tenantParam) {
            // Eğer ID ise direkt bul, slug ise slug'dan bul
            $tenant = is_numeric($tenantParam)
                ? Tenant::find($tenantParam)
                : Tenant::where('slug', $tenantParam)->first();

            if ($tenant) {
                TenantContext::setTenant($tenant);
            }
        }

        return $next($request);
    }
}
