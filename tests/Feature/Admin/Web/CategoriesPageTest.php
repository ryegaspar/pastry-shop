<?php

declare(strict_types=1);

use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;

test('a signed-in admin opens the categories page', function (): void {
	actingAsAdmin()
		->get(route('admin.categories'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Admin/Catalog/Categories'));
});

test('a guest is sent to the admin sign-in page', function (): void {
	get(route('admin.categories'))
		->assertRedirect(route('admin.login'));
});
