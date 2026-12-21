<?php

declare(strict_types=1);

namespace Database\Factories;

use Domain\Shared\Models\Admin;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<Admin>
 */
class AdminFactory extends Factory
{
	protected $model = Admin::class;

	/**
	 * The hashed password, made once: hashing on every row slows a test suite noticeably.
	 */
	protected static ?string $password = null;

	/**
	 * @return array<string, mixed>
	 */
	public function definition(): array
	{
		return [
			'name'           => fake()->name(),
			'email'          => fake()->unique()->safeEmail(),
			'password'       => static::$password ??= Hash::make('password'),
			'remember_token' => Str::random(10),
		];
	}
}
