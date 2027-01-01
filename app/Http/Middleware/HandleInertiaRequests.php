<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
	/**
	 * The admin's root template. The public area has its own, picked in rootView().
	 *
	 * @var string
	 */
	protected $rootView = 'admin';

	/**
	 * Picks the root template by host: each area has its own, loading its own entry. The public
	 * one carries what the server-rendered pages need in <head>; the admin one the colour-mode and
	 * sidebar classes.
	 */
	public function rootView(Request $request): string
	{
		return $request->isPublic() ? 'public' : $this->rootView;
	}

	/**
	 * The props every page receives. Typed in resources/js/types/inertia.d.ts: keep the two in
	 * step. Each area only shares its own signed-in account; a prop for one area is absent on the
	 * other's responses.
	 *
	 * @return array<string, mixed>
	 */
	public function share(Request $request): array
	{
		if ($request->isAdmin()) {
			return [
				...parent::share($request),
				'auth' => [
					'admin' => fn(): ?array => $request->user('admin')?->only(['id', 'name', 'email']),
				],
			];
		}

		return [
			...parent::share($request),
			'auth' => [
				'customer' => fn(): ?array => $request->user('web')?->only(['id', 'name', 'email', 'email_verified_at']),
			],
			'shop' => config('shop'),
		];
	}
}
