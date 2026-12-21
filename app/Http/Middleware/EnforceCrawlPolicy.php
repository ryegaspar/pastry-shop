<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Domain\Shared\Support\CrawlPolicy;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sets the noindex header on every public response while {@see CrawlPolicy} is blocked, for the
 * crawlers that fetch pages robots.txt refused them. Indexed pages included: they only drop
 * {@see PreventSearchIndexing}, not this.
 *
 * Mounted on the public route group as a whole, outermost, so responses other middleware on that
 * group builds and returns itself (a 503, a JSON refusal) carry the header too.
 */
class EnforceCrawlPolicy
{
	public function __construct(private readonly CrawlPolicy $crawl) {}

	/**
	 * @param Closure(Request): Response $next
	 */
	public function handle(Request $request, Closure $next): Response
	{
		$response = $next($request);

		if ($this->crawl->blocked()) {
			PreventSearchIndexing::apply($response);
		}

		return $response;
	}
}
