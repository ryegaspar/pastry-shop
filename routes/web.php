<?php

declare(strict_types=1);

use App\Http\Controllers\RefreshCsrfToken;
use App\Http\Controllers\RobotsController;
use Illuminate\Support\Facades\Route;

/*
 * Routes that answer on every host, outside the area groups in bootstrap/app.php. Replaces the
 * `welcome` route `laravel new` writes here.
 *
 * robots.txt sits at the same path on every host and the controller answers for whichever host
 * asked. The CSRF refresh is called by resources/js/bootstrap.ts on a 419, from either area.
 */

Route::get('robots.txt', RobotsController::class)->name('robots');

Route::get('csrf-token', RefreshCsrfToken::class)->name('csrf-token');
