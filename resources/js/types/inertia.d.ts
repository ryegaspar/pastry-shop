import '@inertiajs/core'

/*
 * Everything HandleInertiaRequests::share() puts on every response, so `usePage().props.*` and
 * `$page.props.*` are typed without each call site restating them.
 *
 * Inertia v3 takes these through `InertiaConfig`'s `sharedPageProps` key rather than by
 * augmenting `PageProps` directly. Keys left out still resolve, but as `unknown`.
 *
 * share() answers per area, so a prop marked "Admin only" or "Public only" is absent on the other
 * area's responses. vue-tsc cannot catch a read from the wrong side; don't do it.
 */
declare module '@inertiajs/core' {
	export interface InertiaConfig {
		sharedPageProps: {
			auth: {
				/** Admin only: the signed-in admin, or null for a guest (every Admin/Auth page). */
				admin?: {
					id: number
					name: string
					email: string
				} | null
				/** Public only: the signed-in customer, or null for a guest. */
				customer?: {
					id: number
					name: string
					email: string
					email_verified_at: string | null
				} | null
			}
			/** Public only: the shop's details, from config/shop.php. */
			shop: {
				name: string
				address: string
				phone: string
				text_phone: string
				hours: { days: string, open: string }[]
				is_demo: boolean
			}
		}
	}
}
