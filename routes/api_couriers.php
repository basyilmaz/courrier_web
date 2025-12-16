<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Courier\Http\Controllers\Api\CourierLocationController;

Route::middleware(['api'])
    ->prefix('api/couriers')
    ->name('api.couriers.')
    ->group(function (): void {
        Route::post('/{courier}/location', [CourierLocationController::class, 'store'])
            ->name('location.store');
    });
