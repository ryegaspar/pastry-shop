<?php

declare(strict_types=1);

use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;

use function Pest\Laravel\putJson;

/**
 * The variant's current details, as the edit form sends them when nothing was changed.
 *
 * @param array<string, mixed> $overrides
 *
 * @return array<string, mixed>
 */
function validVariantUpdateParams(Variant $variant, array $overrides = []): array
{
	return [
		'name'        => $variant->name,
		'description' => $variant->description,
		'is_active'   => $variant->is_active,
		...$overrides,
	];
}

test('a guest cannot update a variant', function (): void {
	$variant = Variant::factory()->create(['name' => 'Large']);

	putJson(
		route('admin.variants.update', $variant),
		validVariantUpdateParams($variant, ['name' => 'Big']),
	)->assertUnauthorized();

	expect($variant->refresh()->name)->toBe('Large');
});

test('an admin updates a variant and keeps its prices', function (): void {
	$variant = Variant::factory()
		->has(Price::factory()->active()->state(['amount' => 1650]))
		->create(['name' => 'Large', 'description' => 'Serves 8–12']);

	actingAsAdmin()
		->putJson(route('admin.variants.update', $variant), validVariantUpdateParams($variant, [
			'name'        => 'Big',
			'description' => 'Serves 8–10',
			'is_active'   => false,
		]))
		->assertOk()
		->assertJsonPath('message', 'Variant updated.')
		->assertJsonPath('data.name', 'Big')
		->assertJsonPath('data.active_price', 1650);

	$variant->refresh();
	$price = $variant->prices()->sole();

	expect($variant->name)->toBe('Big')
		->and($variant->description)->toBe('Serves 8–10')
		->and($variant->is_active)->toBeFalse()
		->and($price->amount)->toBe(1650)
		->and($price->active)->toBeTrue();
});

test('a variant can be saved with its own name unchanged', function (): void {
	$variant = Variant::factory()->create(['name' => 'Large']);

	actingAsAdmin()
		->putJson(route('admin.variants.update', $variant), validVariantUpdateParams($variant))
		->assertOk();
});

test('a variant cannot take the name of another variant of its product', function (): void {
	$product = Product::factory()->has(Variant::factory()->state(['name' => 'Regular']))->create();
	$large = Variant::factory()->for($product)->create(['name' => 'Large']);

	actingAsAdmin()
		->putJson(route('admin.variants.update', $large), validVariantUpdateParams($large, ['name' => 'Regular']))
		->assertUnprocessable()
		->assertOnlyJsonValidationErrors('name');

	expect($large->refresh()->name)->toBe('Large');
});
