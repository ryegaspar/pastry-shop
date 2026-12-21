<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tells search engines to keep the response out of their index.
 *
 * Unlike a robots.txt Disallow, which only asks a crawler not to fetch and leaves a linked-to URL
 * indexable on the strength of the link alone, this header is honoured as a removal instruction,
 * but only if the page is fetched, so anything carrying it must stay crawlable. See
 * {@see \App\Http\Controllers\RobotsController} for how the two halves are divided.
 *
 * Mounted on every area's route group as a whole in bootstrap/app.php, so every response is
 * covered by construction rather than by a list of routes kept in step. The public area then
 * excludes the pages it wants indexed with `withoutMiddleware(PreventSearchIndexing::class)`, which
 * is why a new public route is unindexed until someone decides otherwise.
 */
class PreventSearchIndexing
{
	/**
	 * @param Closure(Request): Response $next
	 */
	public function handle(Request $request, Closure $next): Response
	{
		return self::apply($next($request));
	}

	/**
	 * The directive itself, for code that decides indexability per response rather than per
	 * route, so it spells the header the same way.
	 */
	public static function apply(Response $response): Response
	{
		$response->headers->set('X-Robots-Tag', 'noindex, nofollow');

		return $response;
	}
}
