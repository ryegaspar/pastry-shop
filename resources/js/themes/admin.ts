import Aura from '@primeuix/themes/aura'
import { definePreset } from '@primeuix/themes'

/*
 * The admin area's PrimeVue preset: Aura in the shop's black and gold, as `light-dark(light, dark)`
 * pairs. Override tokens here, not in CSS. The black sidebar is the exception: its colours are in
 * app.css (`app-sidebar-colors`).
 */
export const adminTheme = definePreset(Aura, {
	primitive: {
		/* A pinker red in dark mode, so delete stands apart from the gold. */
		red: {
			300: 'light-dark(#fca5a5, #ffa3ae)',
			400: 'light-dark(#f87171, #ff7a8a)',
		},
	},
	semantic: {
		primary: {
			50: 'light-dark(#f5e6c4, #fcf4da)',
			100: 'light-dark(#ecd6a3, #f9e9b8)',
			200: 'light-dark(#dfbd72, #f6dd97)',
			300: 'light-dark(#c99c3f, #f0cd6c)',
			400: 'light-dark(#a27620, #e6bb45)',
			500: 'light-dark(#7a5410, #c99a1f)',
			600: 'light-dark(#65450d, #846100)',
			700: 'light-dark(#50360a, #564002)',
			800: 'light-dark(#3c2808, #413003)',
			900: 'light-dark(#2a1c05, #2e2203)',
			950: 'light-dark(#1a1103, #1d1502)',
		},
		surface: {
			0: 'light-dark(#faf6ee, #f8f6f1)',
			50: 'light-dark(#ede6d9, #f0eee8)',
			100: 'light-dark(#e3dac9, #e2dfd7)',
			200: 'light-dark(#d3c8b3, #cdc9bf)',
			300: 'light-dark(#b9ac94, #b5b0a5)',
			400: 'light-dark(#918570, #9c978b)',
			500: 'light-dark(#62584a, #757168)',
			600: 'light-dark(#4e463a, #524f48)',
			700: 'light-dark(#383129, #393731)',
			800: 'light-dark(#29241e, #282622)',
			900: 'light-dark(#1d1915, #1c1b18)',
			950: 'light-dark(#12100d, #131210)',
		},
	},
	components: {
		tag: {
			/* A warmer green than Aura's mint. */
			success: {
				background: 'light-dark(#dbe5bd, color-mix(in srgb, #a9c767, transparent 82%))',
				color: 'light-dark(#45601f, #c3da90)',
			},
		},
	},
})
