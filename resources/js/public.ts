import './bootstrap'
import '../css/public.css'

import {
	configureApp, layout, resolve, title
} from '@/publicApp'
import {
	createSSRApp, h
} from 'vue'
import { createInertiaApp } from '@inertiajs/vue3'

/*
 * createSSRApp rather than createApp: the public area is server-rendered, so Vue must hydrate the
 * markup already in the document instead of discarding it and rendering from scratch. The admin
 * stays on createApp in admin.ts; AreaServiceProvider keeps it out of SSR by host.
 */
createInertiaApp({
	title,
	resolve,
	layout,
	progress: { color: '#4B5563' },
	defaults: { visitOptions: () => ({ viewTransition: true }) },
	setup({
		el, App, props, plugin
	}) {
		const VueApp = configureApp(createSSRApp({ render: () => h(App, props) }))
			.use(plugin)

		VueApp.mount(el)

		return VueApp
	},
})
