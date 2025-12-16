<?php

declare(strict_types=1);

namespace Modules\Master\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class MasterServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->registerRoutes();
        $this->loadViews();
        $this->loadMigrations();
    }

    protected function registerRoutes(): void
    {
        Route::middleware(['web', 'auth', 'master.super_admin'])
            ->prefix('master')
            ->name('master.')
            ->group(base_path('routes/master.php'));
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path('modules/Master/Resources/views'),
            'master'
        );
    }

    protected function loadMigrations(): void
    {
        $this->loadMigrationsFrom(
            base_path('modules/Master/Database/migrations')
        );
    }
}
