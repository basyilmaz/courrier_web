<?php

declare(strict_types=1);

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Master\Models\AuditLog;
use Modules\Master\Models\SystemModule;

class SystemModuleController extends Controller
{
    public function index(): View
    {
        $modules = SystemModule::orderBy('id', 'asc')->paginate(20);

        return view('master::modules.index', [
            'modules' => $modules,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:255', 'unique:system_modules,slug'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'version' => ['nullable', 'string', 'max:50'],
        ]);

        $module = SystemModule::create($data);

        AuditLog::create([
            'user_id' => $request->user()?->id,
            'action' => 'module_created',
            'description' => 'Modül oluşturuldu: ' . $module->slug,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()
            ->route('master.modules.index')
            ->with('status', 'Modül başarıyla oluşturuldu.');
    }

    public function toggle(Request $request, SystemModule $module): RedirectResponse
    {
        $module->is_enabled = ! $module->is_enabled;
        $module->save();

        AuditLog::create([
            'user_id' => $request->user()?->id,
            'action' => 'module_toggled',
            'description' => sprintf(
                'Modül %s durumu değişti: %s',
                $module->slug,
                $module->is_enabled ? 'aktif' : 'pasif'
            ),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()
            ->route('master.modules.index')
            ->with('status', 'Modül durumu güncellendi.');
    }
}
