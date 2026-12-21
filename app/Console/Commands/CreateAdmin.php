<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Domain\Shared\Models\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * Creates an admin. The way the first admin comes to exist, in production as anywhere: there is no
 * admin registration, and seeders are for local data only. Asks for each value it isn't given, and
 * holds the password to the same rule every other form does (`Password::defaults()`).
 */
class CreateAdmin extends Command
{
	protected $signature = 'admin:create
		{--name= : The admin\'s name}
		{--email= : The email they sign in with}
		{--password= : Their password (prompted, hidden, when left out)}';

	protected $description = 'Create an admin who can sign in to the admin area';

	public function handle(): int
	{
		$input = [
			'name'     => $this->option('name') ?? text('Name', required: true),
			'email'    => strtolower((string)($this->option('email') ?? text('Email', required: true))),
			'password' => $this->option('password') ?? password('Password', required: true),
		];

		$validator = Validator::make($input, [
			'name'     => ['required', 'string', 'max:255'],
			'email'    => ['required', 'email', 'max:255', Rule::unique(Admin::class)],
			'password' => ['required', 'string', Password::defaults()],
		]);

		if ($validator->fails()) {
			foreach ($validator->errors()->all() as $error) {
				$this->components->error($error);
			}

			return self::FAILURE;
		}

		$admin = Admin::create($input);

		$this->components->info("Admin {$admin->email} created. They can sign in at https://" . adminUrl() . '/login.');

		return self::SUCCESS;
	}
}
