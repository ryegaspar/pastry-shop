<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;

test('a guest can open the home page', function (): void {
	get(route('public.home'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Public/Home'));
});
