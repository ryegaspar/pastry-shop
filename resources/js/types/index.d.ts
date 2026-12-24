/*
 * Shared application types, imported as `import type { X } from '@/types'`.
 *
 * Wired into every file through tsconfig.json's `"types": ["vite/client", "./resources/js/types"]`,
 * which resolves this directory to this file, so it has to exist even while empty.
 *
 * Declare shapes as type aliases (`export type X = { ... }`), not interfaces.
 */
/**
 * One entry of a `SortSelect`: `value` is the `sort` query parameter exactly as the back end
 * reads it — a column name, `-`-prefixed for descending.
 */
export type SortOption = {
	label: string
	value: string
}

/**
 * One action on a card row, rendered by `RowActions`. `href` renders an Inertia `<Link>`;
 * `command` renders a Button. A Link cannot be disabled, so an action that must be blocked while
 * a row's request is in flight has to be a `command`.
 */
export type RowAction = {
	label: string
	/** A FontAwesome name, which must be in vite.config.ts's `include` list. */
	icon: string
	href?: string
	command?: () => void
	/** Defaults to `secondary`. Destructive actions pass `danger`. */
	severity?: 'secondary' | 'danger'
	/** False hides the action; absent means shown, as in SplitButton's `model`. */
	visible?: boolean
	/** Disables this `command` action alone and is its tooltip. */
	disabledReason?: string
}

/**
 * What a filter panel needs of the `useFilters` result a page hands it through `v-model:filters`:
 * the values it binds and the `reset` its Clear button calls. `TValues` lists the fields the panel
 * shows, so a typo in `filters.values.<name>` is a type error.
 */
export type FilterModel<TValues> = {
	values: TValues
	reset: () => Promise<void>
}

/** How grave a confirmation is; `ConfirmDialogContent` picks its icon and accept button from it. */
export type ConfirmSeverity = 'danger' | 'warn' | 'question'
