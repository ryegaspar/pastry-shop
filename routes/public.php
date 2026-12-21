<?php

declare(strict_types=1);

use App\Http\Controllers\Public\Web\HomeController;
use App\Http\Middleware\PreventSearchIndexing;
use Illuminate\Support\Facades\Route;

/*
 * The public area. Registered in bootstrap/app.php under `->domain(baseUrl())` and
 * `->name('public.')`, with EnforceCrawlPolicy and PreventSearchIndexing on the whole group.
 *
 * Every page here is unindexed until it opts in: a page meant for search results drops the
 * noindex header with `->withoutMiddleware(PreventSearchIndexing::class)`, as the home page does.
 * Sign-in and the account pages keep it. EnforceCrawlPolicy still blocks everything before launch.
 */

require __DIR__ . '/public_fortify.php';

Route::get('/', HomeController::class)
	->withoutMiddleware(PreventSearchIndexing::class)
	->name('home');
