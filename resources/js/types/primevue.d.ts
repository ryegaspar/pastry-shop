import type { ConfirmSeverity } from '@/types'

/**
 * `confirm.require()` takes an object literal, so an option PrimeVue does not declare fails the
 * excess property check. `severity` is read by `ConfirmDialogContent`, not by PrimeVue.
 */
declare module 'primevue/confirmationoptions' {
	interface ConfirmationOptions {
		severity?: ConfirmSeverity
	}
}
