<?php

declare(strict_types=1);

use App\Http\Controllers\Public\Web\ContactController;
use App\Http\Controllers\Public\Web\HomeController;
use App\Http\Controllers\Public\Web\MenuController;
use App\Http\Middleware\PreventSearchIndexing;
use Illuminate\Support\Facades\Route;

/*
 * The public area. Registered in bootstrap/app.php under `->domain(baseUrl())` and
 * `->name('public.')`, with EnforceCrawlPolicy and PreventSearchIndexing on the whole group.
 *
 * Every page here is unindexed until it opts in: a page meant for search results drops the
 * noindex header with `->withoutMiddleware(PreventSearchIndexing::class)`, as Home, Menu and Contact do.
 * Sign-in and the account pages keep it. EnforceCrawlPolicy still blocks everything before launch.
 */

require __DIR__ . '/public_fortify.php';

Route::get('/', HomeController::class)
	->withoutMiddleware(PreventSearchIndexing::class)
	->name('home');

Route::get('menu', MenuController::class)
	->withoutMiddleware(PreventSearchIndexing::class)
	->name('menu');

Route::get('contact', ContactController::class)
	->withoutMiddleware(PreventSearchIndexing::class)
	->name('contact');
