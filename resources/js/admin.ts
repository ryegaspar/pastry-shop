import './bootstrap'
import '../css/app.css'
import 'virtual:wirevue/icons'

import {
	createApp, h
} from 'vue'
import AdminLayout from '@/Layouts/Admin/Layout.vue'
import ConfirmationService from 'primevue/confirmationservice'
import type { DefineComponent } from 'vue'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import PrimeVue from 'primevue/config'
import StyleClass from 'primevue/styleclass'
import ToastService from 'primevue/toastservice'
import Tooltip from 'primevue/tooltip'
import { adminTheme } from '@/themes/admin'
import { createInertiaApp } from '@inertiajs/vue3'
import { createPinia } from 'pinia'
import { config as fontAwesomeConfig } from '@fortawesome/fontawesome-svg-core'
import { markAppBooted } from '@/Helpers/AppBoot'
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers'

/*
 * The admin area's browser entry. It is client-rendered only: AreaServiceProvider keeps it out of
 * SSR by host, so it uses createApp, not createSSRApp.
 */

/* See app.css: the FontAwesome stylesheet is imported into the `base` layer there instead. */
fontAwesomeConfig.autoAddCss = false

const appName = import.meta.env.VITE_APP_NAME || 'Laravel'

createInertiaApp({
	title: title => (title ? `${title} - ${appName}` : appName),
	/*
	 * Scoped to Pages/Admin: the admin host only renders Admin/* components, and a wider glob would
	 * build every public page into this bundle as unreachable chunks.
	 */
	resolve: (name: string) => resolvePageComponent(
		`./Pages/${name}.vue`,
		import.meta.glob<DefineComponent>('./Pages/Admin/**/*.vue')
	),
	/*
	 * Every admin page sits in the admin layout unless it declares its own. Admin/Auth pages render
	 * before there is a signed-in admin, which the layout assumes, so they get none. This goes
	 * through the `layout` option rather than writing onto the resolved page module: under dev SSR
	 * a page module does not import its layout, so editing Layout.vue would leave the cached page
	 * on the old one. Same pattern in both areas, so it stays safe if this area ever gets SSR.
	 */
	layout: (name: string) => (name.startsWith('Admin/Auth/') ? undefined : AdminLayout),
	progress: { color: '#4B5563' },
	defaults: { visitOptions: () => ({ viewTransition: true }) },
	setup({
		el, App, props, plugin
	}) {
		const VueApp = createApp({ render: () => h(App, props) })
			.use(plugin)
			.use(createPinia())
			.use(PrimeVue, {
				license: import.meta.env.VITE_PRIMEUI_LICENSE,
				ripple: true,
				theme: {
					preset: adminTheme,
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
		VueApp.component('FontAwesomeIcon', FontAwesomeIcon)

		VueApp.directive('tooltip', Tooltip)
			.directive('styleclass', StyleClass)

		VueApp.mount(el)
		markAppBooted()
	},
})
