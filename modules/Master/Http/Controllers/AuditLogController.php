<?php

declare(strict_types=1);

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Modules\Master\Models\AuditLog;

class AuditLogController extends Controller
{
    public function index(): View
    {
        $logs = AuditLog::with('user')
            ->latest()
            ->paginate(50);

        return view('master::audit.index', [
            'logs' => $logs,
        ]);
    }
}
