import 'virtual:wirevue/icons'

import type {
	App, DefineComponent
} from 'vue'
import ConfirmationService from 'primevue/confirmationservice'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import PrimeVue from 'primevue/config'
import PublicLayout from '@/Layouts/Public/Layout.vue'
import ToastService from 'primevue/toastservice'
import Tooltip from 'primevue/tooltip'
import { config as fontAwesomeConfig } from '@fortawesome/fontawesome-svg-core'
import { publicTheme } from '@/themes/public'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'

/*
 * Everything the public area needs to build its Vue app, shared by the browser entry (public.ts)
 * and the server renderer (ssr.ts), so the two cannot drift into rendering the same page
 * differently. A divergence surfaces as a hydration mismatch, not an error, which is far harder
 * to trace.
 *
 * Deliberately imports no CSS: stylesheets are a browser concern and public.ts owns them. The icon
 * library is imported here because icons must resolve server-side too.
 */

/*
 * See public.css: the FontAwesome stylesheet is imported into the `base` layer there. Left on,
 * FontAwesome would also inject it from JavaScript, and a server-rendered page would paint every
 * icon at its intrinsic size until hydration.
 */
fontAwesomeConfig.autoAddCss = false

const appName = import.meta.env.VITE_APP_NAME || 'Laravel'

export const title = (title: string) => (title ? `${title} - ${appName}` : appName)

/*
 * Scoped to Pages/Public: the public host only renders Public/* components, and a wider glob would
 * build every admin page into the server bundle as unreachable chunks.
 */
export const resolve = (name: string) => resolvePageComponent(
	`./Pages/${name}.vue`,
	import.meta.glob<DefineComponent>('./Pages/Public/**/*.vue')
)

/*
 * Every public page sits in the public layout unless it declares its own. This goes through
 * createInertiaApp's `layout` option rather than writing the layout onto the resolved page module:
 * in dev SSR a page module does not import the layout, so editing Layout.vue left the cached page
 * pointing at the old layout and the server rendered a stale header the browser then failed to
 * hydrate.
 */
export const layout = () => PublicLayout

export const configureApp = (app: App) => {
	app.use(PrimeVue, {
		license: import.meta.env.VITE_PRIMEUI_LICENSE,
		ripple: true,
		theme: {
			preset: publicTheme,
			options: {
				darkModeSelector: '.app-dark',
				cssLayer: {
					name: 'primevue',
					order: 'theme, base, primevue, components, utilities',
				},
			},
		},
	})
		.use(ConfirmationService)
		.use(ToastService)

	/* Registered globally, so types/components.d.ts declares it. Keep the two in step. */
	app.component('FontAwesomeIcon', FontAwesomeIcon)

	app.directive('tooltip', Tooltip)

	return app
}
