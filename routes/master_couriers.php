<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Courier\Http\Controllers\Master\CourierManagementController;

Route::middleware(['web', 'auth', 'master.super_admin'])
    ->prefix('master/couriers')
    ->name('master.couriers.')
    ->group(function (): void {
        Route::get('/', [CourierManagementController::class, 'index'])->name('index');
        Route::get('/create', [CourierManagementController::class, 'create'])->name('create');
        Route::post('/', [CourierManagementController::class, 'store'])->name('store');
        Route::get('/{courier}/edit', [CourierManagementController::class, 'edit'])->name('edit');
        Route::put('/{courier}', [CourierManagementController::class, 'update'])->name('update');
        Route::delete('/{courier}', [CourierManagementController::class, 'destroy'])->name('destroy');

        Route::post('/{courier}/tenants/{tenant}', [CourierManagementController::class, 'attachTenant'])
            ->name('tenants.attach');
        Route::delete('/{courier}/tenants/{tenant}', [CourierManagementController::class, 'detachTenant'])
            ->name('tenants.detach');
    });
