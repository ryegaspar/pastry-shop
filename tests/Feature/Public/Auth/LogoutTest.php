<?php

declare(strict_types=1);

beforeEach(function (): void {
	bootPublicFortify();
});

test('a guest cannot sign out', function (): void {
	$this->post(route('public.logout'))
		->assertRedirect(route('public.login'));
});

test('a customer signs out', function (): void {
	actingAsCustomer()
		->post(route('public.logout'))
		->assertRedirect();

	$this->assertGuest('web');
});
