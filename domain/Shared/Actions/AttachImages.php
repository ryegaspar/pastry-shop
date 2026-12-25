<?php

declare(strict_types=1);

namespace Domain\Shared\Actions;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Spatie\Image\Enums\ImageDriver;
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
	 */
	public static function replace(HasMedia $model, UploadedFile $file, string $collection): Media
	{
		return $model->addMedia(self::sanitise($file))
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
	private static function sanitise(UploadedFile $file): string
	{
		// Room to decode and rotate the largest photo the upload rules accept.
		ini_set('memory_limit', '512M');

		$destination = sys_get_temp_dir() . '/' . Str::uuid()->toString() . '.' . self::FORMAT;

		Image::useImageDriver(ImageDriver::Gd)
			->loadFile((string)$file->getRealPath())
			->format(self::FORMAT)
			->quality(self::QUALITY)
			->save($destination);

		return $destination;
	}

	/**
	 * The uploader's own filename, with the extension of the format it is stored in.
	 */
	private static function fileNameFor(UploadedFile $file): string
	{
		$stem = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

		return ($stem !== '' ? $stem : 'image') . '.' . self::FORMAT;
	}
}
