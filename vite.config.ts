import icons, { starterIcons } from '@ryegaspar/wirevue/icons/vite'
import { defineConfig } from 'vite'
import inertia from '@inertiajs/vite'
import laravel from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'
import vue from '@vitejs/plugin-vue'
import { wayfinder } from '@laravel/vite-plugin-wayfinder'

export default defineConfig({
	/*
	 * Vue strips hydration mismatch warnings from a production build, so a clean console on a
	 * built bundle is no evidence that hydration is clean: a mismatch is silently patched up.
	 * Building with VUE_HYDRATION_DETAILS=1 puts the warnings back, which is the only way to
	 * check the bundle SSR really serves. Off by default: it costs bundle size and reports
	 * internals to the console.
	 */
	define: { __VUE_PROD_HYDRATION_MISMATCH_DETAILS__: process.env.VUE_HYDRATION_DETAILS === '1' },
	/*
	 * The `@` alias is declared here *and* in tsconfig.json's `paths`. Vite resolves imports
	 * from this one; the type checker and editors read the other. They must agree.
	 */
	resolve: { alias: { '@': '/resources/js' } },
	plugins: [
		laravel({
			input: [
				'resources/js/admin.ts', 'resources/js/public.ts'
			],
			refresh: true,
		}),
		/*
		 * The SSR entry has to be named: with two client entries the plugin cannot guess which
		 * one to server-render, and only the public one should be.
		 */
		inertia({ ssr: { entry: 'resources/js/ssr.ts' } }),
		/*
		 * The FontAwesome library, generated in memory as `virtual:wirevue/icons`. There is no
		 * file to edit: add a name here instead, each with a one-line reason below.
		 * - faSun, faMoon, faCircleHalfStroke: the Light / Dark / System switch, in the admin sidebar
		 *   and the public header.
		 * - faLayerGroup: the sidebar's Catalog → Categories item.
		 * - faBreadSlice: the sidebar's Catalog → Products item.
		 * - far:faCircleQuestion: the icon on a `question` confirmation.
		 */
		icons({
			include: [
				...starterIcons, 'faBreadSlice', 'faCircleHalfStroke', 'faLayerGroup', 'faMoon', 'faSun', 'far:faCircleQuestion'
			],
		}),
		tailwindcss(),
		wayfinder(),
		vue({
			template: {
				transformAssetUrls: {
					base: null,
					includeAbsolute: false,
				},
			},
		}),
	],
})
