import {
	configureApp, layout, resolve, title
} from '@/publicApp'
import {
	createSSRApp, h
} from 'vue'
import { Theme } from '@primeuix/styled'
import { createInertiaApp } from '@inertiajs/vue3'
import createServer from '@inertiajs/vue3/server'
import { renderToString } from 'vue/server-renderer'

/*
 * The server renderer for the public area. Note what is absent next to public.ts: no ./bootstrap,
 * no stylesheets, no progress bar and no view transitions. All of them are browser concerns with
 * nothing to act on here, and importing them would only give the Node process ways to fail.
 *
 * There is no mount step. renderToString hands markup back to Inertia, and the browser entry
 * adopts it.
 */

/*
 * PrimeVue builds its design tokens at runtime and injects them as <style> tags once the bundle
 * boots. Server-rendered, the markup would arrive with every colour an undefined custom property,
 * so the page paints unstyled until hydration. The same stylesheet is extracted and shipped in the
 * head instead. The theme is fixed for the process lifetime, so it is built once, lazily, because
 * it can only be read after an app has been configured.
 */
let themeStyles: string | null = null

const getThemeStyles = () => {
	themeStyles ??= Theme.getCommonStyleSheet('', {}, {}) as string

	return themeStyles
}

createServer(async page => {
	const rendered = await createInertiaApp({
		page,
		render: renderToString,
		title,
		resolve,
		layout,
		setup({
			App, props, plugin
		}) {
			return configureApp(createSSRApp({ render: () => h(App, props) }))
				.use(plugin)
		},
	})

	rendered.head.push(getThemeStyles())

	return rendered
})
