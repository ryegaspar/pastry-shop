<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Shop details
|--------------------------------------------------------------------------
|
| What the public site shows about the shop. The address, hours and phone
| numbers are placeholders, so nobody testing the demo rings the real shop.
|
*/

return [
	'name'       => 'Da Je Medfield',
	'address'    => '123 Main Street, Medfield, MA',
	'phone'      => '508-555-0100',
	'text_phone' => '508-555-0101',
	'hours'      => [
		['days' => 'Monday', 'open' => 'Closed'],
		['days' => 'Tuesday to Friday', 'open' => '6 am – 4 pm'],
		['days' => 'Saturday and Sunday', 'open' => '8 am – 2 pm'],
	],

	// Shows the "Design demo" strip on every public page. Off unless SHOP_DEMO turns it on.
	'is_demo'    => (bool)env('SHOP_DEMO', false),
];
