<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Tenant\Http\Controllers\TenantDashboardController;

Route::middleware(['web', 'auth', 'tenant.context', 'tenant.member'])
    ->prefix('tenant/{tenant}')
    ->name('tenant.')
    ->group(function (): void {
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])
            ->name('dashboard');
    });
