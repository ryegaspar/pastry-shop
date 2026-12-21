/**
 * Whether the browser app has finished its first mount. Until then every component is part of the
 * initial page, so it must not animate in. After it, a component that mounts was reached by an
 * Inertia visit. The admin layout uses this to fade the page in when signing in moves from the
 * layout-less login page into the app.
 */
let isBooted = false

export function markAppBooted(): void {
	isBooted = true
}

export function isAppBooted(): boolean {
	return isBooted
}
