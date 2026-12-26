<?php

declare(strict_types=1);

/*
 * Uploads the image rules let through but GD can't open. Loaded by tests/Pest.php.
 */

use Illuminate\Http\UploadedFile;

/**
 * A png cut off halfway, as a broken download would leave it.
 */
function truncatedPng(): UploadedFile
{
	$png = UploadedFile::fake()->image('margherita.png', 200, 200)->getContent();

	return UploadedFile::fake()->createWithContent('margherita.png', substr($png, 0, intdiv(strlen($png), 2)));
}
