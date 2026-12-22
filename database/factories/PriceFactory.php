<?php

declare(strict_types=1);

namespace Database\Factories;

use Domain\Shared\Models\Price;
use Domain\Shared\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Price>
 */
class PriceFactory extends Factory
{
	protected $model = Price::class;

	/**
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'variant_id'  => Variant::factory(),
			'amount'      => fake()->numberBetween(100, 5000),
			'description' => null,
			'active'      => false,
		];
	}

	public function active(): static
	{
		return $this->state(['active' => true]);
	}
}
