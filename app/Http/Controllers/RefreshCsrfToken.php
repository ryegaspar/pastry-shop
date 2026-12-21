<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Issues a fresh CSRF token. resources/js/bootstrap.ts calls it when a request comes back 419
 * (the session's token went stale), then replays that request once. The new token reaches the
 * browser in the XSRF-TOKEN cookie, which axios reads by itself.
 */
class RefreshCsrfToken extends Controller
{
	public function __invoke(Request $request): JsonResponse
	{
		$request->session()->regenerateToken();

		return response()->json();
	}
}
