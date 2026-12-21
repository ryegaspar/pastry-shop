<?php

declare(strict_types=1);

/*
 * Stand-ins for outside services. Loaded by tests/Pest.php.
 */

use Illuminate\Contracts\Validation\UncompromisedVerifier;
use Illuminate\Support\Facades\Http;

/**
 * Answers "never breached" for Have I Been Pwned, which `Password::defaults()` calls through
 * `uncompromised()` for every password that clears the complexity rules.
 *
 * Registered for every test in tests/Pest.php: left alone, each of those submissions puts a real
 * request on the wire, which is slow, depends on the network, and sends hash prefixes of the
 * suite's fixtures to a third party.
 */
function fakeHaveIBeenPwned(): void
{
	Http::fake(['api.pwnedpasswords.com/*' => Http::response('')]);
}

/**
 * Makes the breach check refuse every password. Bound at the verifier contract rather than by
 * faking Have I Been Pwned's wire format, which the project does not own.
 */
function breachEveryPassword(): void
{
	app()->bind(UncompromisedVerifier::class, fn() => new class implements UncompromisedVerifier {
		public function verify($data): bool
		{
			return false;
		}
	});
}
