<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;

beforeEach(function (): void {
	config()->set('shop.name', 'Test Bakery');
	config()->set('shop.phone', '555-0199');
	config()->set('shop.is_demo', false);
});

test('public pages carry the shop details', function (): void {
	get(route('public.home'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->where('shop.name', 'Test Bakery')
			->where('shop.phone', '555-0199')
			->where('shop.is_demo', false));
});

test('admin pages do not carry the shop details', function (): void {
	actingAsAdmin()
		->get(route('admin.categories'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->missing('shop'));
});
