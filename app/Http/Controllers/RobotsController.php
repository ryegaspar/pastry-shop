<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Domain\Shared\Support\CrawlPolicy;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Serves `/robots.txt` for every host the app answers on.
 *
 * All areas share one document root, so a static `public/robots.txt` would hand the admin host the
 * same file as the public site, and a static file is served before a route ever runs, so it cannot
 * differ per host. The document is built here instead. Delete `public/robots.txt` if it exists.
 *
 * robots.txt only asks a crawler not to fetch; it cannot keep a URL out of the index once something
 * links to it. The noindex header carries the directive that can, and the two are divided by what
 * the area is for:
 *
 * - **The admin** is refused outright, always. {@see \App\Http\Middleware\PreventSearchIndexing}
 *   sits on its group too.
 * - **The public area, while crawling is allowed,** stays fetchable even on pages kept out of
 *   results (sign-in, the account flows), so a crawler can reach them and read the noindex header
 *   they carry. Disallowing those would hide the very directive that removes them.
 * - **The public area, while blocked,** is refused wholesale, with
 *   {@see \App\Http\Middleware\EnforceCrawlPolicy} adding the header for crawlers that fetch
 *   regardless. {@see CrawlPolicy} sets out why that pairing is only right before launch.
 *
 * Add a `Sitemap:` line to the open body once the site has a sitemap route. Never on the refused
 * body: it would point a crawler at a URL the same file has just told it not to fetch.
 */
class RobotsController extends Controller
{
	public function __invoke(Request $request, CrawlPolicy $crawl): Response
	{
		$refused = $request->isAdmin() || $crawl->blocked();

		$body = $refused
			? "User-agent: *\nDisallow: /\n"
			: "User-agent: *\nDisallow:\n";

		return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
	}
}
