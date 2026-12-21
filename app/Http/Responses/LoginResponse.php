<?php

declare(strict_types=1);

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

/**
 * Where a sign-in goes next, for either area. The sign-in forms post over XHR (wirevue's useForm),
 * so a JSON request gets the URL to visit; anything else is redirected there.
 */
class LoginResponse implements LoginResponseContract
{
	/**
	 * @param Request $request
	 */
	public function toResponse($request): JsonResponse|RedirectResponse
	{
		$home = $request->isAdmin() ? route('admin.dashboard') : route('public.home');
		$redirect = $this->intendedForHost($request, $request->getHost(), $home);

		return $request->wantsJson()
			? response()->json([
				'two_factor' => false,
				'redirect'   => $redirect,
			])
			: redirect()->to($redirect);
	}

	/**
	 * The intended URL from the session, honoured only when it points at this host. Anything else
	 * (missing, foreign host, unparseable) falls back, so a poisoned `url.intended` cannot send a
	 * freshly signed-in account off-site or across to the other area.
	 */
	private function intendedForHost(Request $request, string $host, string $fallback): string
	{
		$intended = $request->session()->pull('url.intended');

		if (is_string($intended) && parse_url($intended, PHP_URL_HOST) === $host) {
			return $intended;
		}

		return $fallback;
	}
}
