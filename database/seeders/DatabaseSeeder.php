<?php

declare(strict_types=1);

namespace Database\Seeders;

use Domain\Shared\Models\Admin;
use Domain\Shared\Models\Customer;
use Illuminate\Database\Seeder;

/**
 * Local development accounts and the shop's catalog; never run in production, where the first admin
 * comes from `admin:create`. Replaces the seeder `laravel new` writes, which creates a User this app doesn't
 * have. Both accounts sign in with the password `password`.
 */
class DatabaseSeeder extends Seeder
{
	public function run(): void
	{
		Admin::factory()->create([
			'name'  => 'Admin',
			'email' => 'admin@example.com',
		]);

		Customer::factory()->create([
			'name'  => 'Customer',
			'email' => 'customer@example.com',
		]);

		$this->call(CatalogSeeder::class);
	}
}
