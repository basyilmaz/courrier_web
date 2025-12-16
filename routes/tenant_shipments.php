<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Shipment\Http\Controllers\Tenant\TenantShipmentController;

Route::middleware(['web', 'auth', 'tenant.context', 'tenant.member'])
    ->prefix('tenant/{tenant}/shipments')
    ->name('tenant.shipments.')
    ->group(function (): void {
        Route::get('/', [TenantShipmentController::class, 'index'])->name('index');
        Route::get('/create', [TenantShipmentController::class, 'create'])->name('create');
        Route::post('/', [TenantShipmentController::class, 'store'])->name('store');
        Route::get('/{shipment}', [TenantShipmentController::class, 'show'])->name('show');
        Route::get('/{shipment}/edit', [TenantShipmentController::class, 'edit'])->name('edit');
        Route::put('/{shipment}', [TenantShipmentController::class, 'update'])->name('update');
        Route::delete('/{shipment}', [TenantShipmentController::class, 'destroy'])->name('destroy');

        Route::post('/{shipment}/assign-courier', [TenantShipmentController::class, 'assignCourier'])
            ->name('assign_courier');

        Route::post('/{shipment}/status', [TenantShipmentController::class, 'updateStatus'])
            ->name('status.update');

        Route::post('/{shipment}/price', [TenantShipmentController::class, 'price'])
            ->name('price');
    });
