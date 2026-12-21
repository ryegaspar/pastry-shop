<?php

declare(strict_types=1);

namespace Domain\Public\Actions\Auth;

use Domain\Shared\Models\Customer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\UpdatesUserProfileInformation;

/**
 * Fortify's profile update, for the public area. A changed email has to be verified again.
 */
class UpdateCustomerProfileInformation implements UpdatesUserProfileInformation
{
	/**
	 * @param Customer $user
	 * @param array<string, mixed> $input
	 */
	public function update($user, array $input): void
	{
		Validator::make($input, [
			'name'  => ['required', 'string', 'max:255'],
			'email' => ['required', 'string', 'email', 'max:255', Rule::unique(Customer::class)->ignore($user->id)],
		])->validateWithBag('updateProfileInformation');

		$email = strtolower($input['email']);

		if ($email === $user->email) {
			$user->forceFill(['name' => $input['name']])->save();

			return;
		}

		$user->forceFill([
			'name'              => $input['name'],
			'email'             => $email,
			'email_verified_at' => null,
		])->save();

		$user->sendEmailVerificationNotification();
	}
}
