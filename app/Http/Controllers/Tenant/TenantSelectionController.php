<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TenantSelectionController extends Controller
{
    /**
     * Kullanıcının erişebileceği tenant listesini göster.
     */
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        // Super admin için tüm tenantları göster
        if ($user->is_super_admin) {
            $tenants = \Modules\Tenant\Models\Tenant::where('status', 'active')
                ->orderBy('name')
                ->get();
        } else {
            // Normal kullanıcı için sadece bağlı olduğu tenantları göster
            $tenants = $user->tenants()
                ->where('status', 'active')
                ->orderBy('name')
                ->get();
        }

        // Eğer sadece 1 tenant varsa direkt yönlendir
        if ($tenants->count() === 1) {
            return redirect()->route('tenant.dashboard', ['tenant' => $tenants->first()->slug]);
        }

        // Hiç tenant yoksa master dashboard'a yönlendir (super admin için)
        if ($tenants->isEmpty() && $user->is_super_admin) {
            return redirect()->route('master.dashboard');
        }

        return view('tenant.select', compact('tenants'));
    }

    /**
     * Seçilen tenant'a yönlendir.
     */
    public function select(Request $request): RedirectResponse
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
        ]);

        $tenant = \Modules\Tenant\Models\Tenant::findOrFail($request->tenant_id);
        $user = Auth::user();

        // Yetki kontrolü
        if (!$user->is_super_admin && !$user->tenants()->where('tenants.id', $tenant->id)->exists()) {
            abort(403, 'Bu tenant\'a erişim yetkiniz bulunmamaktadır.');
        }

        return redirect()->route('tenant.dashboard', ['tenant' => $tenant->slug]);
    }
}
