<?php

declare(strict_types=1);

namespace Modules\Tenant\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Master\Models\AuditLog;
use Modules\Tenant\Models\Tenant;

class TenantManagementController extends Controller
{
    public function index(): View
    {
        $tenants = Tenant::query()->orderByDesc('created_at')->paginate(10);

        return view('tenant::admin.index', [
            'tenants' => $tenants,
        ]);
    }

    public function create(): View
    {
        return view('tenant::admin.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:100', 'alpha_dash', 'unique:tenants,slug'],
            'code' => ['nullable', 'string', 'max:50', 'unique:tenants,code'],
            'status' => ['required', 'string', 'in:active,suspended'],
            'plan' => ['nullable', 'string', 'max:50'],
            'trial_ends_at' => ['nullable', 'date'],
            'domain' => ['nullable', 'string', 'max:255'],
        ]);

        $tenant = Tenant::query()->create($data);

        if ($request->user()) {
            AuditLog::record(
                $request->user()->id,
                'tenant_created',
                sprintf('Tenant %s (%s) oluşturuldu', $tenant->name, $tenant->slug),
                $request->ip(),
                $request->userAgent()
            );
        }

        return redirect()
            ->route('master.tenants.index')
            ->with('status', 'Tenant oluşturuldu.');
    }
}
