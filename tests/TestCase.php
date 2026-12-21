<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

/**
 * Replaces the empty TestCase `laravel new` writes.
 */
abstract class TestCase extends BaseTestCase
{
	protected function setUp(): void
	{
		parent::setUp();

		/*
		 * An Inertia page render otherwise needs public/build/manifest.json: it passes locally,
		 * where a build exists, and fails in CI with "Vite manifest not found".
		 */
		$this->withoutVite();
	}
}
