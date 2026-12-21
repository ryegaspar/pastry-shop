<?php

declare(strict_types=1);

namespace Domain\Public\Actions\Auth;

use Domain\Shared\Models\Customer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\CreatesNewUsers;

/**
 * Fortify's registration action, for the public area. Fortify signs the new customer in and sends
 * the verification mail (Registered event) after this returns.
 */
class CreateNewCustomer implements CreatesNewUsers
{
	/**
	 * @param array<string, mixed> $input
	 */
	public function create(array $input): Customer
	{
		Validator::make($input, [
			'name'     => ['required', 'string', 'max:255'],
			'email'    => ['required', 'string', 'email', 'max:255', Rule::unique(Customer::class)],
			'password' => ['required', 'string', Password::defaults(), 'confirmed'],
		])->validate();

		return Customer::create([
			'name'     => $input['name'],
			'email'    => strtolower($input['email']),
			'password' => $input['password'],
		]);
	}
}
