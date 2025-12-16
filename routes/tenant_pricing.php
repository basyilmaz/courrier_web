<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Pricing\Http\Controllers\Tenant\TenantPricingRuleController;

Route::middleware(['web', 'auth', 'tenant.context', 'tenant.member'])
    ->prefix('tenant/{tenant}/pricing-rules')
    ->name('tenant.pricing_rules.')
    ->group(function (): void {
        Route::get('/', [TenantPricingRuleController::class, 'index'])->name('index');
        Route::get('/create', [TenantPricingRuleController::class, 'create'])->name('create');
        Route::post('/', [TenantPricingRuleController::class, 'store'])->name('store');
        Route::get('/{rule}/edit', [TenantPricingRuleController::class, 'edit'])->name('edit');
        Route::put('/{rule}', [TenantPricingRuleController::class, 'update'])->name('update');
        Route::delete('/{rule}', [TenantPricingRuleController::class, 'destroy'])->name('destroy');
    });
