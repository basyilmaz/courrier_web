<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Modules\Customer\Http\Controllers\CustomerController;
use Modules\Customer\Http\Controllers\CustomerFileController;
use Modules\Customer\Http\Controllers\CustomerNoteController;

Route::middleware(['web', 'auth', 'tenant.context', 'tenant.member'])
    ->prefix('tenant/{tenant}/customers')
    ->name('tenant.customers.')
    ->group(function (): void {
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
        Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('destroy');

        Route::post('/{customer}/notes', [CustomerNoteController::class, 'store'])
            ->name('notes.store');

        Route::delete('/{customer}/notes/{note}', [CustomerNoteController::class, 'destroy'])
            ->name('notes.destroy');

        Route::post('/{customer}/files', [CustomerFileController::class, 'store'])
            ->name('files.store');

        Route::delete('/{customer}/files/{file}', [CustomerFileController::class, 'destroy'])
            ->name('files.destroy');
    });
