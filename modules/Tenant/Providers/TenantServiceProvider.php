<?php

declare(strict_types=1);

namespace Modules\Tenant\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TenantServiceProvider extends ServiceProvider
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
        if (file_exists(base_path('routes/tenant.php'))) {
            $this->loadRoutesFrom(base_path('routes/tenant.php'));
        }
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path('modules/Tenant/Resources/views'),
            'tenant'
        );
    }

    protected function loadMigrations(): void
    {
        $this->loadMigrationsFrom(
            base_path('modules/Tenant/Database/migrations')
        );
    }
}
