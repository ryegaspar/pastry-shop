<?php

declare(strict_types=1);

namespace Database\Factories;

use Domain\Shared\Models\Price;
use Domain\Shared\Models\Product;
use Domain\Shared\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Variant>
 */
class VariantFactory extends Factory
{
	protected $model = Variant::class;

	/**
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'product_id'  => Product::factory(),
			'name'        => Str::title(fake()->unique()->words(2, true)),
			'description' => null,
			'is_active'   => true,
		];
	}

	/**
	 * A variant always has an active price, so one made without any prices gets one.
	 */
	public function configure(): static
	{
		return $this->afterCreating(function (Variant $variant): void {
			if ($variant->prices()->doesntExist()) {
				Price::factory()->for($variant)->active()->create();
			}
		});
	}
}
