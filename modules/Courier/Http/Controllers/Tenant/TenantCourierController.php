<?php

declare(strict_types=1);

namespace Modules\Courier\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\View\View;
use Modules\Courier\Models\Courier;

class TenantCourierController extends Controller
{
    public function index(): View
    {
        $tenantId = TenantContext::id();

        $couriers = Courier::query()
            ->whereHas('tenants', fn ($q) => $q->where('tenants.id', $tenantId))
            ->orderBy('first_name')
            ->paginate(20);

        return view('courier::tenant.index', [
            'couriers' => $couriers,
        ]);
    }

    public function show($tenant, Courier $courier): View
    {
        $tenantId = TenantContext::id();

        $allowed = $courier->tenants()
            ->where('tenants.id', $tenantId)
            ->exists();

        if (!$allowed) {
            abort(403);
        }

        $courier->load(['tenants' => fn ($q) => $q->where('tenants.id', $tenantId)]);

        return view('courier::tenant.show', [
            'courier' => $courier,
            'pivot' => $courier->tenants->first()?->pivot,
        ]);
    }
}
