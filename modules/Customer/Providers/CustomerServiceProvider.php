<?php

declare(strict_types=1);

namespace Modules\Customer\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CustomerServiceProvider extends ServiceProvider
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
        if ($this->app->routesAreCached()) {
            return;
        }

        if (file_exists(base_path('routes/tenant_customers.php'))) {
            Route::middleware('web')
                ->group(base_path('routes/tenant_customers.php'));
        }
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path('modules/Customer/Resources/views'),
            'customer'
        );
    }

    protected function loadMigrations(): void
    {
        $this->loadMigrationsFrom(
            base_path('modules/Customer/Database/migrations')
        );
    }
}
