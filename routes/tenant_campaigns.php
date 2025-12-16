<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Pricing\Http\Controllers\Tenant\TenantCampaignController;

Route::middleware(['web', 'auth', 'tenant.context', 'tenant.member'])
    ->prefix('tenant/{tenant}/campaigns')
    ->name('tenant.campaigns.')
    ->group(function (): void {
        Route::get('/', [TenantCampaignController::class, 'index'])->name('index');
        Route::get('/create', [TenantCampaignController::class, 'create'])->name('create');
        Route::post('/', [TenantCampaignController::class, 'store'])->name('store');
        Route::get('/{campaign}/edit', [TenantCampaignController::class, 'edit'])->name('edit');
        Route::put('/{campaign}', [TenantCampaignController::class, 'update'])->name('update');
        Route::delete('/{campaign}', [TenantCampaignController::class, 'destroy'])->name('destroy');
    });
