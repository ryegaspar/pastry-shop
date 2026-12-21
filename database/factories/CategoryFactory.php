<?php

declare(strict_types=1);

namespace Database\Factories;

use Domain\Shared\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
	protected $model = Category::class;

	/**
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'name'        => Str::title(fake()->unique()->words(2, true)),
			'description' => null,
			'is_active'   => true,
		];
	}
}
