<?php

declare(strict_types=1);

use Domain\Shared\Actions\AttachImages;
use Domain\Shared\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * A landscape jpg whose EXIF says it was taken with the phone held upright (orientation 6).
 */
function sidewaysPhonePhoto(): UploadedFile
{
	$jpg = UploadedFile::fake()->image('photo.jpg', 200, 100)->getContent();
	$exif = "Exif\0\0MM\0\x2A\0\0\0\x08\0\x01\x01\x12\0\x03\0\0\0\x01\0\x06\0\0\0\0\0\0";
	$segment = "\xFF\xE1" . pack('n', strlen($exif) + 2) . $exif;

	return UploadedFile::fake()->createWithContent('photo.jpg', substr($jpg, 0, 2) . $segment . substr($jpg, 2));
}

test('a stored photo is upright and carries no EXIF', function (): void {
	Storage::fake('public');
	$product = Product::factory()->create();

	$image = AttachImages::replace($product, sidewaysPhonePhoto(), 'image');

	$stored = Storage::disk('public')->get($image->getPathRelativeToRoot());
	[$width, $height] = getimagesizefromstring($stored);

	expect([$width, $height])->toBe([100, 200])
		->and($image->file_name)->toBe('photo.webp')
		->and(stripos($stored, 'exif'))->toBeFalse();
});
