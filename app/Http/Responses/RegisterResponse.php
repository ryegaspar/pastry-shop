<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

/**
 * Where a new customer goes after registering: the verification notice, because email
 * verification is on and they have not verified yet. Registration only exists on the public area.
 */
class RegisterResponse implements RegisterResponseContract
{
	/**
	 * @param Request $request
	 */
	public function toResponse($request): JsonResponse|RedirectResponse
	{
		$redirect = route('public.verification.notice');

		return $request->wantsJson()
			? response()->json(['redirect' => $redirect], 201)
			: redirect()->to($redirect);
	}
}
