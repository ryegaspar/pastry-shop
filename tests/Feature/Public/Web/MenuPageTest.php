<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;
use Inertia\Testing\AssertableInertia;

use function Pest\Laravel\get;

test('a guest can open the menu', function (): void {
	Product::factory()
		->for(Category::factory()->state(['name' => 'Focaccia']))
		->create(['name' => 'Margherita Focaccia']);

	get(route('public.menu'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Public/Menu')
			->has('sections', 1)
			->where('sections.0.categories.0.products.0.name', 'Margherita Focaccia'));
});

test('the menu opens with an empty catalog', function (): void {
	get(route('public.menu'))
		->assertOk()
		->assertInertia(fn(AssertableInertia $page) => $page->component('Public/Menu')
			->has('sections', 0));
});
