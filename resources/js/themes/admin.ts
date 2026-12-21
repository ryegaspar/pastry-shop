import Aura from '@primeuix/themes/aura'
import { definePreset } from '@primeuix/themes'

/*
 * The admin area's PrimeVue preset: Aura, unchanged until the project gives the admin its own
 * colours. Override tokens here (`semantic.primary`, `colorScheme.light.surface`, …), not in CSS.
 */
export const adminTheme = definePreset(Aura, {})
