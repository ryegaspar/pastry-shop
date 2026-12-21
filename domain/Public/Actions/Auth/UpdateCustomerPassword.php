<?php

declare(strict_types=1);

namespace Domain\Public\Actions\Auth;

use Domain\Shared\Models\Customer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\UpdatesUserPasswords;

/**
 * Fortify's password change for a signed-in customer.
 */
class UpdateCustomerPassword implements UpdatesUserPasswords
{
	/**
	 * @param Customer $user
	 * @param array<string, mixed> $input
	 */
	public function update($user, array $input): void
	{
		Validator::make($input, [
			'current_password' => ['required', 'string', 'current_password:web'],
			'password'         => ['required', 'string', Password::defaults(), 'confirmed'],
		])->validateWithBag('updatePassword');

		$user->forceFill(['password' => $input['password']])->save();
	}
}
