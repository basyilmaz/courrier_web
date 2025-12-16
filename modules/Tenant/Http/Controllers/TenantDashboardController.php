<?php

declare(strict_types=1);

namespace Modules\Tenant\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Modules\Tenant\Models\TenantNote;

class TenantDashboardController extends Controller
{
    public function index(Request $request)
    {
        $tenant = TenantContext::getTenant();

        $recentNotes = null;
        if ($tenant) {
            $recentNotes = TenantNote::query()
                ->where('tenant_id', $tenant->id)
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('tenant::dashboard', [
            'tenant' => $tenant,
            'recentNotes' => $recentNotes,
        ]);
    }
}
