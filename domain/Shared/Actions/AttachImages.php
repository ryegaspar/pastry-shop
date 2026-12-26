<?php

declare(strict_types=1);

namespace Domain\Shared\Actions;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\Image\Enums\ImageDriver;
use Spatie\Image\Exceptions\CouldNotLoadImage;
use Spatie\Image\Image;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * The single entry point for storing an uploaded image. No uploaded bytes are ever stored: each file
 * is decoded, turned upright and re-encoded first, which drops its EXIF. The stored original is a
 * public URL, so GPS left on a phone photo would be a published location.
 */
class AttachImages
{
	private const string FORMAT = 'webp';

	private const int QUALITY = 85;

	/**
	 * Replace the image in a `singleFile()` collection. The collection removes the previous image
	 * once the new one is stored, so a failed upload leaves the old one in place.
	 *
	 * @param string $field The form field that shows the error when the image can't be opened.
	 *
	 * @throws ValidationException
	 */
	public static function replace(HasMedia $model, UploadedFile $file, string $collection, string $field = 'image'): Media
	{
		return $model->addMedia(self::sanitise($file, $field))
			->usingFileName(self::fileNameFor($file))
			->toMediaCollection($collection);
	}

	/**
	 * Re-encode into a temp file, which media-library then moves into place.
	 *
	 * GD is named rather than left to the package, which prefers Imagick when it is installed, and
	 * Imagick carries EXIF over into the new file. Loading already applies the EXIF orientation;
	 * calling `orientation()` as well would turn the image twice.
	 */
	private static function sanitise(UploadedFile $file, string $field): string
	{
		// Room to decode and rotate the largest photo the upload rules accept.
		ini_set('memory_limit', '512M');

		$destination = sys_get_temp_dir() . '/' . Str::uuid()->toString() . '.' . self::FORMAT;

		try {
			Image::useImageDriver(ImageDriver::Gd)
				->loadFile((string)$file->getRealPath())
				->format(self::FORMAT)
				->quality(self::QUALITY)
				->save($destination);
		} catch (CouldNotLoadImage) {
			// The upload rules only check the file's type, so a damaged or animated image gets this far.
			throw ValidationException::withMessages([
				$field => "This image can't be read. It may be damaged or animated. Try another one.",
			]);
		}

		return $destination;
	}

	/**
	 * The uploader's own filename, with the extension of the format it is stored in.
	 */
	private static function fileNameFor(UploadedFile $file): string
	{
		$name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

		// Shortens long names, so the preview's longer filename still fits.
		$stem = Str::limit($name, 100, '');

		return ($stem !== '' ? $stem : 'image') . '.' . self::FORMAT;
	}
}
