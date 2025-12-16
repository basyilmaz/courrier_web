<?php

declare(strict_types=1);

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\Master\Models\AuditLog;
use Modules\Master\Models\SystemModule;

class MasterDashboardController extends Controller
{
    public function index()
    {
        $activeModuleCount = SystemModule::where('is_enabled', true)->count();
        $inactiveModuleCount = SystemModule::where('is_enabled', false)->count();

        $recentAuditLogs = AuditLog::with('user')
            ->latest()
            ->limit(10)
            ->get();

        return view('master::dashboard', [
            'activeModuleCount' => $activeModuleCount,
            'inactiveModuleCount' => $inactiveModuleCount,
            'recentAuditLogs' => $recentAuditLogs,
        ]);
    }
}
