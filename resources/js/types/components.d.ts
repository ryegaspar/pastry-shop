import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

/*
 * Components registered on the Vue app rather than imported per file, so no template gives the
 * type system an import to learn them from. This list must stay in step with the
 * `app.component(...)` calls in admin.ts and publicApp.ts. PrimeVue components are imported per
 * file, so none of them belong here.
 *
 * `@vue/runtime-core` rather than `vue`: that is the interface vue-tsc resolves a template
 * against. With `checkUnknownComponents` on in tsconfig.json, a component missing from this list
 * is a type error.
 */
declare module '@vue/runtime-core' {
	interface GlobalComponents {
		FontAwesomeIcon: typeof FontAwesomeIcon
	}
}

export {}
