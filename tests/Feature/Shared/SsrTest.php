<?php

declare(strict_types=1);

use Inertia\Ssr\Gateway;

/*
 * Only the public area is server-rendered (AreaServiceProvider). The gateway decides per request;
 * its decision is a protected method, so it is called through a closure bound to the gateway
 * rather than by standing up an SSR server.
 */

function ssrIsEnabledOnHost(string $host): bool
{
	config()->set('inertia.ssr.enabled', true);
	request()->headers->set('HOST', $host);

	$gateway = app(Gateway::class);

	return (fn(): bool => $this->ssrIsEnabled(request()))->call($gateway);
}

test('the admin host is never server-rendered', function (): void {
	expect(ssrIsEnabledOnHost(adminUrl()))->toBeFalse();
});

test('the public host is server-rendered', function (): void {
	expect(ssrIsEnabledOnHost(baseUrl()))->toBeTrue();
});
