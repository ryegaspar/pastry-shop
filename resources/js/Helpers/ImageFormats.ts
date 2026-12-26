/**
 * The image formats an upload accepts on the client. Must stay in step with the `mimes:` rule on
 * the server's image fields (StoreProductRequest). MIME types rather than extensions, so
 * `image/jpeg` covers both `.jpg` and `.jpeg`.
 */
export const acceptedImageMimeTypes = [
	'image/jpeg', 'image/png', 'image/webp'
]

/** Ready for a file input's `accept` attribute. */
export const acceptedImageAccept = acceptedImageMimeTypes.join(',')

/** The same list as prose, for guidance text. */
export const acceptedImageLabelText = 'JPG, PNG or WebP'

/**
 * Whether a file is one the server will accept. Drag-and-drop bypasses the input's `accept`
 * filter, so without this a HEIC or GIF would only fail once the form is submitted.
 */
export function isAcceptedImage(file: File): boolean {
	return acceptedImageMimeTypes.includes(file.type)
}

/** The largest image an upload accepts, in MB. Must stay in step with the `max:` rule on the server's image fields. */
export const maxImageSizeMb = 5

/** Whether a file is small enough for the server to accept. */
export function isAcceptedImageSize(file: File): boolean {
	return file.size <= maxImageSizeMb * 1024 * 1024
}

/** Bytes in a readable unit, e.g. 1572864 → "1.5 MB". */
export function formatFileSize(bytes: number): string {
	if (bytes < 1024) {
		return `${bytes} B`
	}

	if (bytes < 1024 * 1024) {
		return `${Math.round(bytes / 1024)} KB`
	}

	return `${(bytes / (1024 * 1024)).toFixed(1)} MB`
}
