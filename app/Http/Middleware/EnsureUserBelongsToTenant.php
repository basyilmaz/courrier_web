<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserBelongsToTenant
{
    /**
     * Kullanıcının mevcut tenant'a erişim yetkisi olup olmadığını kontrol eder.
     * Super admin tüm tenant'lara erişebilir.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        $tenant = TenantContext::getTenant();

        // Tenant yoksa geç
        if (!$tenant) {
            return $next($request);
        }

        // Super admin her yere erişebilir
        if ($user && $user->is_super_admin) {
            return $next($request);
        }

        // Kullanıcı bu tenant'a bağlı mı kontrol et
        if ($user && $user->tenants()->where('tenants.id', $tenant->id)->exists()) {
            return $next($request);
        }

        // Yetkisiz erişim
        abort(403, 'Bu tenant\'a erişim yetkiniz bulunmamaktadır.');
    }
}
