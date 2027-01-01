import {
	primary, surface
} from '@/themes/palette'
import Aura from '@primeuix/themes/aura'
import { definePreset } from '@primeuix/themes'

/* The public area's PrimeVue preset: Aura in the shop's black and gold (palette.ts). */
export const publicTheme = definePreset(Aura, {
	semantic: {
		primary,
		surface,
	},
})
