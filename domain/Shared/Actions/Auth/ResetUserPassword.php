<?php

declare(strict_types=1);

namespace Domain\Shared\Actions\Auth;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

/**
 * Fortify's password reset, for both areas. Fortify has already found the account through the
 * area's broker (`fortify.passwords`, set per host), so this only sets the new password.
 */
class ResetUserPassword implements ResetsUserPasswords
{
	/**
	 * @param Authenticatable $user
	 * @param array<string, mixed> $input
	 */
	public function reset($user, array $input): void
	{
		Validator::make($input, [
			'password' => ['required', 'string', Password::defaults(), 'confirmed'],
		])->validate();

		$user->forceFill(['password' => $input['password']])->save();
	}
}
