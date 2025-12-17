<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Tenant\TenantSelectionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

// ============================================
// GEÇİCİ KURULUM ROUTE'LARI - KURULUMDAN SONRA SİLİN!
// ============================================
Route::get('/setup-install-kurye-2024', function () {
    try {
        // Migration çalıştır
        Artisan::call('migrate', ['--force' => true]);
        $migrateOutput = Artisan::output();
        
        // Seed çalıştır
        Artisan::call('db:seed', ['--force' => true]);
        $seedOutput = Artisan::output();
        
        // Storage link oluştur
        Artisan::call('storage:link');
        $storageOutput = Artisan::output();
        
        return response()->json([
            'success' => true,
            'message' => 'Kurulum tamamlandı!',
            'migrate' => $migrateOutput,
            'seed' => $seedOutput,
            'storage' => $storageOutput,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ], 500);
    }
});

Route::get('/setup-check-db', function () {
    try {
        \DB::connection()->getPdo();
        return response()->json([
            'success' => true,
            'message' => 'Veritabanı bağlantısı başarılı!',
            'database' => config('database.connections.mysql.database'),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage(),
        ], 500);
    }
});
// ============================================
// GEÇİCİ ROUTE'LAR SONU
// ============================================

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
