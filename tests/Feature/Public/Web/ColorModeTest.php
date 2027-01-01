<?php

declare(strict_types=1);

test('a dark theme cookie renders the page dark', function (): void {
	$this->withUnencryptedCookie('theme', 'dark')
		->get(route('public.home'))
		->assertOk()
		->assertSee('class="app-dark"', false)
		->assertDontSee('prefers-color-scheme', false);
});

test('a light theme cookie renders the page light', function (): void {
	$this->withUnencryptedCookie('theme', 'light')
		->get(route('public.home'))
		->assertOk()
		->assertDontSee('class="app-dark"', false)
		->assertDontSee('prefers-color-scheme', false);
});

test('without a theme cookie the page follows the computer', function (): void {
	$this->get(route('public.home'))
		->assertOk()
		->assertDontSee('class="app-dark"', false)
		->assertSee('prefers-color-scheme', false);
});
