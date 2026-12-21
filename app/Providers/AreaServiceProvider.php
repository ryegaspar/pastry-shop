<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Inertia\Ssr\SsrRenderFailed;

/**
 * What it takes for the app to answer as separate areas on separate hosts: the request macros
 * every host check goes through, and the server-rendering rules that differ per area.
 */
class AreaServiceProvider extends ServiceProvider
{
	public function register(): void
	{
		Request::macro('isAdmin', fn(): bool => $this->getHost() === adminUrl());
		Request::macro('isPublic', fn(): bool => $this->getHost() === baseUrl());
	}

	public function boot(): void
	{
		/*
		 * Wayfinder emits a protocol-relative '//host/path' for domain-scoped routes unless a
		 * scheme is forced, and every route here is domain-scoped. In the browser that inherits
		 * https from the page, but the server renderer has no page to inherit from: Inertia
		 * resolves hrefs against 'http://localhost' when window is undefined, so every link came
		 * out as http:// server-side and https:// after hydration, a mismatch on every link.
		 * Forcing the scheme makes Wayfinder write an absolute https:// URL both sides agree on.
		 */
		if (str_starts_with((string)config('app.url'), 'https://')) {
			URL::forceScheme('https');
		}

		/*
		 * Server-side rendering earns its keep through SEO and first paint, both of which only
		 * matter to anonymous visitors. The admin sits behind auth, so rendering it on the server
		 * would buy nothing and cost a round trip to the Node process on every page. Evaluated per
		 * request, since the host is not known when the provider boots.
		 */
		Inertia::disableSsr(fn(): bool => ! request()->isPublic());

		/*
		 * A failed server render falls back to client-side rendering, so the visitor gets a
		 * working page and nothing records that the page stopped being server-rendered. This
		 * listener is the only thing between a broken component and finding out months later.
		 *
		 * Deduplicated per component and message, because a component that cannot render on the
		 * server fails on every request, and an untouched log would bury every other entry under
		 * one bug. The cache lookup is wrapped: this path is already degraded, so an unreachable
		 * cache store must mean a noisier log, never an exception thrown out of a listener.
		 */
		Event::listen(function (SsrRenderFailed $event): void {
			$firstOfItsKind = rescue(
				fn(): bool => Cache::add('ssr-failed:' . md5($event->component() . $event->error), true, now()->addHour()),
				true
			);

			if (! $firstOfItsKind) {
				return;
			}

			Log::warning('SSR render failed; page fell back to client-side rendering', $event->toArray());
		});
	}
}
