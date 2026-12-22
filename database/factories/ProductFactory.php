<?php

declare(strict_types=1);

namespace Database\Factories;

use Domain\Shared\Models\Category;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
	protected $model = Product::class;

	/**
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'category_id' => Category::factory(),
			'name'        => Str::title(fake()->unique()->words(3, true)),
			'description' => null,
			'is_active'   => true,
		];
	}

	/**
	 * A product always has a variant, so one made without any gets a "Default".
	 */
	public function configure(): static
	{
		return $this->afterCreating(function (Product $product): void {
			if ($product->variants()->doesntExist()) {
				Variant::factory()->for($product)->create(['name' => 'Default']);
			}
		});
	}
}
