<?php

declare(strict_types=1);

use Domain\Shared\Models\Category;

use function Pest\Laravel\getJson;

test('a guest cannot list category options', function (): void {
	getJson(route('admin.options.categories'))->assertUnauthorized();
});

test('category options list every category by name, inactive ones included', function (): void {
	$muffins = Category::factory()->create(['name' => 'Muffins', 'is_active' => false]);
	$antipasto = Category::factory()->create(['name' => 'Antipasto']);

	actingAsAdmin()
		->getJson(route('admin.options.categories'))
		->assertOk()
		->assertExactJson([
			'data' => [
				['id' => $antipasto->id, 'name' => 'Antipasto'],
				['id' => $muffins->id, 'name' => 'Muffins'],
			],
		]);
});
