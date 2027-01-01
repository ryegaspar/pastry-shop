import {
	primary, surface
} from '@/themes/palette'
import Aura from '@primeuix/themes/aura'
import { definePreset } from '@primeuix/themes'

/*
 * The admin area's PrimeVue preset: Aura in the shop's black and gold (palette.ts). Override
 * admin-only tokens here, not in CSS. The black sidebar is the exception: its colours are in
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
		primary,
		surface,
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
