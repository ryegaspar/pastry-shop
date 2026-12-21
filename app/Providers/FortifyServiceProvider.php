<?php

declare(strict_types=1);

namespace App\Providers;

use App\Http\Responses\LoginResponse;
use App\Http\Responses\RegisterResponse;
use Domain\Public\Actions\Auth\CreateNewCustomer;
use Domain\Public\Actions\Auth\UpdateCustomerPassword;
use Domain\Public\Actions\Auth\UpdateCustomerProfileInformation;
use Domain\Shared\Actions\Auth\ResetUserPassword;
use Domain\Shared\Models\Admin;
use Domain\Shared\Models\Customer;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;

/**
 * Fortify for two areas on two hosts. Register this after AreaServiceProvider in
 * bootstrap/providers.php: register() below calls the `isAdmin()` macro it defines.
 */
class FortifyServiceProvider extends ServiceProvider
{
	public function register(): void
	{
		/*
		 * Each area's routes are listed outright in routes/admin_fortify.php and
		 * routes/public_fortify.php, under that area's name prefix and host.
		 */
		Fortify::ignoreRoutes();

		/*
		 * Per-host config, read by Fortify's controllers on each request. The route files must not
		 * read it: `route:cache` registers them once in the console, where the host comes from
		 * APP_URL, so a guard or feature read there would be frozen with one host's value. Each
		 * route file writes its own guard and lists its own routes instead.
		 *
		 * Both branches set every key, so re-running this provider for the other host (as the
		 * tests' bootAdminFortify() and bootPublicFortify() do) leaves nothing of the first behind.
		 */
		if (request()->isAdmin()) {
			config([
				'fortify.guard'     => 'admin',
				'fortify.passwords' => 'admins',
				'fortify.domain'    => adminUrl(),
				'fortify.features'  => [
					Features::resetPasswords(),
				],
			]);
		} else {
			config([
				'fortify.guard'     => 'web',
				'fortify.passwords' => 'customers',
				'fortify.domain'    => baseUrl(),
				'fortify.features'  => [
					Features::registration(),
					Features::resetPasswords(),
					Features::emailVerification(),
					Features::updateProfileInformation(),
					Features::updatePasswords(),
				],
			]);
		}

		$this->app->singleton(LoginResponseContract::class, LoginResponse::class);
		$this->app->singleton(RegisterResponseContract::class, RegisterResponse::class);
	}

	public function boot(): void
	{
		$this->registerViews();
		$this->registerActions();
		$this->registerNotificationUrls();
		$this->registerRateLimiters();

		/*
		 * One password rule for every form that sets one: registration, reset, change and
		 * `admin:create`. `uncompromised()` checks the Have I Been Pwned range API; tests fake
		 * that call in tests/Pest.php, so it never goes on the wire from a test.
		 */
		Password::defaults(fn(): Password => Password::min(8)
			->letters()
			->mixedCase()
			->numbers()
			->symbols()
			->uncompromised());
	}

	private function registerViews(): void
	{
		Fortify::loginView(fn(Request $request): Response => $request->isAdmin()
			? Inertia::render('Admin/Auth/Login', [
				'status'       => $request->session()->pull('status'),
				'testAccounts' => $this->adminTestAccounts(),
			])
			: Inertia::render('Public/Auth/Login', [
				'status' => $request->session()->pull('status'),
			]));

		Fortify::registerView(fn(): Response => Inertia::render('Public/Auth/Register'));

		Fortify::requestPasswordResetLinkView(fn(Request $request): Response => Inertia::render(
			$request->isAdmin() ? 'Admin/Auth/ForgotPassword' : 'Public/Auth/ForgotPassword',
			['status' => $request->session()->pull('status')]
		));

		Fortify::resetPasswordView(fn(Request $request): Response => Inertia::render(
			$request->isAdmin() ? 'Admin/Auth/ResetPassword' : 'Public/Auth/ResetPassword',
			[
				'email' => (string)$request->input('email'),
				'token' => (string)$request->route('token'),
			]
		));

		/* Only the public area verifies email. */
		Fortify::verifyEmailView(fn(Request $request): Response => Inertia::render('Public/Auth/VerifyEmail', [
			'linkSent' => $request->session()->pull('status') === Fortify::VERIFICATION_LINK_SENT,
		]));
	}

	/**
	 * Every admin, for the quick sign-in dropdown on the admin login page. Outside production only:
	 * the list exposes every admin's email, and the dropdown signs in with the seeders' and factory's
	 * shared password.
	 *
	 * @return list<array{name: string, email: string}>|null
	 */
	private function adminTestAccounts(): ?array
	{
		if (app()->isProduction()) {
			return null;
		}

		return Admin::query()
			->orderBy('name')
			->get(['name', 'email'])
			->map(fn(Admin $admin): array => ['name' => $admin->name, 'email' => $admin->email])
			->all();
	}

	private function registerActions(): void
	{
		Fortify::createUsersUsing(CreateNewCustomer::class);
		Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
		Fortify::updateUserProfileInformationUsing(UpdateCustomerProfileInformation::class);
		Fortify::updateUserPasswordsUsing(UpdateCustomerPassword::class);
	}

	private function registerNotificationUrls(): void
	{
		/*
		 * Laravel's reset mail links to `route('password.reset')`, but each area's route carries its
		 * prefix, so the stock link throws RouteNotFoundException. The area is picked from the
		 * notifiable rather than the request host, and the URL is absolute so it takes the route's
		 * own domain: the mail renders the same from any host or a queue worker.
		 */
		ResetPassword::createUrlUsing(function (Admin|Customer $notifiable, string $token): string {
			$route = $notifiable instanceof Admin ? 'admin.password.reset' : 'public.password.reset';

			return route($route, [
				'token' => $token,
				'email' => $notifiable->getEmailForPasswordReset(),
			]);
		});

		/* The verification mail has the same problem. Only customers verify. */
		VerifyEmail::createUrlUsing(fn(Customer $notifiable): string => URL::temporarySignedRoute(
			'public.verification.verify',
			now()->addMinutes((int)config('auth.verification.expire', 60)),
			[
				'id'   => $notifiable->getKey(),
				'hash' => sha1($notifiable->getEmailForVerification()),
			]
		));
	}

	/**
	 * The sizes come from `fortify.rate_limits`, so they can be retuned without a deploy and tests
	 * can set their own. Every key carries the host, so one area cannot exhaust the other's
	 * allowance.
	 *
	 * The address terms hold only while the server takes traffic directly: behind a load balancer
	 * with no trusted proxy list every request resolves to the balancer's address, and each per-IP
	 * limit becomes one allowance shared by every visitor. Configure `trustProxies(at: …)` in
	 * bootstrap/app.php before putting the app behind one.
	 */
	private function registerRateLimiters(): void
	{
		/*
		 * Every limit must pass. The first is Fortify's own (one identifier from one address); the
		 * second carries no address, so it holds against a distributed guess at one account. The
		 * public area adds two with no identifier, against one visitor walking a list of emails.
		 */
		RateLimiter::for('login', function (Request $request): array {
			$identifier = $this->normalised($request->input(Fortify::username()));
			$host = $request->getHost();

			$limits = [
				$this->limit('login', 'identifier_ip')->by("{$host}|{$identifier}|{$request->ip()}"),
				$this->limit('login', 'identifier')->by("{$host}|{$identifier}"),
			];

			if ($request->isPublic()) {
				$limits[] = $this->limit('login', 'session')->by("{$host}|session|{$request->session()->getId()}");
				$limits[] = $this->limit('login', 'ip')->by("{$host}|ip|{$request->ip()}");
			}

			return $limits;
		});

		/*
		 * The whole recovery flow (link request, token page, new password) shares one allowance per
		 * address, because the broker's own throttle only counts per email and does nothing against
		 * someone spraying many addresses or walking the token space.
		 */
		RateLimiter::for('password-reset', fn(Request $request): Limit => $this->limit('password-reset', 'ip')
			->by("{$request->getHost()}|{$request->ip()}"));

		RateLimiter::for('password-reset-session', fn(Request $request): Limit => $this->limit('password-reset', 'session')
			->by("{$request->getHost()}|session|{$request->session()->getId()}"));

		RateLimiter::for('register', function (Request $request): array {
			$keys = [
				'email'   => $this->normalised($request->input('email')),
				'session' => $request->session()->getId(),
				'ip'      => (string)$request->ip(),
			];

			return collect($keys)
				->map(fn(string $value, string $name): Limit => $this->limit('register', $name)
					->by("{$request->getHost()}|{$name}|{$value}"))
				->values()
				->all();
		});
	}

	private function limit(string $limiter, string $key): Limit
	{
		$size = config("fortify.rate_limits.{$limiter}.{$key}");

		return Limit::perMinutes((int)$size['minutes'], (int)$size['attempts']);
	}

	/**
	 * Lower-cased and transliterated, so `Jane@…` and `jane@…` share a counter.
	 */
	private function normalised(mixed $value): string
	{
		return Str::transliterate(Str::lower(is_string($value) ? $value : ''));
	}
}
