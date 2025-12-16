<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Tenant\TenantSelectionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('master.dashboard'));

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform');

Route::middleware(['web', 'auth'])->group(function (): void {
    Route::get('/select-tenant', [TenantSelectionController::class, 'index'])->name('tenant.select');
    Route::post('/select-tenant', [TenantSelectionController::class, 'select'])->name('tenant.select.post');

    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        \Illuminate\Support\Facades\Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    })->name('logout');
});
require base_path('routes/master.php');
require base_path('routes/tenant.php');
require base_path('routes/tenant_customers.php');
require base_path('routes/master_couriers.php');
require base_path('routes/tenant_couriers.php');
require base_path('routes/api_couriers.php');
require base_path('routes/tenant_shipments.php');
require base_path('routes/tenant_pricing.php');
require base_path('routes/tenant_campaigns.php');
