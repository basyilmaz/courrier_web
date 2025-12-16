<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Courier\Http\Controllers\Tenant\TenantCourierController;

Route::middleware(['web', 'auth', 'tenant.context', 'tenant.member'])
    ->prefix('tenant/{tenant}/couriers')
    ->name('tenant.couriers.')
    ->group(function (): void {
        Route::get('/', [TenantCourierController::class, 'index'])->name('index');
        Route::get('/{courier}', [TenantCourierController::class, 'show'])->name('show');
    });
