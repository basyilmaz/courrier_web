<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Master\Http\Controllers\AuditLogController;
use Modules\Master\Http\Controllers\MasterDashboardController;
use Modules\Master\Http\Controllers\SystemModuleController;
use Modules\Tenant\Http\Controllers\TenantManagementController;

Route::get('/', [MasterDashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/modules', [SystemModuleController::class, 'index'])
    ->name('modules.index');

Route::post('/modules', [SystemModuleController::class, 'store'])
    ->name('modules.store');

Route::patch('/modules/{module}/toggle', [SystemModuleController::class, 'toggle'])
    ->name('modules.toggle');

Route::get('/audit-logs', [AuditLogController::class, 'index'])
    ->name('audit.index');

Route::get('/tenants', [TenantManagementController::class, 'index'])
    ->name('tenants.index');

Route::get('/tenants/create', [TenantManagementController::class, 'create'])
    ->name('tenants.create');

Route::post('/tenants', [TenantManagementController::class, 'store'])
    ->name('tenants.store');
