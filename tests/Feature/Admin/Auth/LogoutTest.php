<?php

declare(strict_types=1);

beforeEach(function (): void {
	bootAdminFortify();
});

test('a guest cannot sign out', function (): void {
	$this->post(route('admin.logout'))
		->assertRedirect(route('admin.login'));
});

test('an admin signs out', function (): void {
	actingAsAdmin()
		->post(route('admin.logout'))
		->assertRedirect();

	$this->assertGuest('admin');
});
