<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;

test('a guest is sent to the admin sign-in page', function (): void {
	get(route('admin.products'))
		->assertRedirect(route('admin.login'));
});

test('a signed-in admin opens the products page', function (): void {
	actingAsAdmin()
		->get(route('admin.products'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Admin/Catalog/Products'));
});
