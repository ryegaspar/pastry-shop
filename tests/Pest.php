<?php

declare(strict_types=1);

/*
 * The suite's base test case and the setup every test shares.
 *
 * Shared helpers live in tests/Helpers/, one file per topic, and are loaded below. They are global
 * functions: Pest loads every test file into one process, so a helper declared in two test files is
 * a fatal redeclaration once the whole suite runs. A new shared helper goes in the matching Helpers
 * file. A helper only one test file uses (a payload builder, say) stays in that file, with a name
 * unique to it.
 */

use Illuminate\Foundation\Testing\RefreshDatabase;

foreach (glob(__DIR__ . '/Helpers/*.php') as $helpers) {
	require_once $helpers;
}

pest()->extend(Tests\TestCase::class)
	->use(RefreshDatabase::class)
	->beforeEach(function (): void {
		/*
		 * Laravel pads every failed sign-in and password-reset call to at least 200 ms so response
		 * time can't reveal whether an account exists. Tests that fail sign-ins on purpose (the
		 * throttle tests) would spend most of the suite's time asleep, so the padding is off here.
		 */
		config(['auth.timebox_duration' => 0]);
		fakeHaveIBeenPwned();
	})
	->in('Feature', 'Unit');
