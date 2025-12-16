<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::middleware('api')->get('/health', fn () => ['ok' => true]);
