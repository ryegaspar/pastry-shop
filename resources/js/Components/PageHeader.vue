<script setup lang="ts">
/*
 * The page header band, on every admin page.
 *
 * One row, not two: the title and its subtitle sit beside the actions rather than above
 * them, and the row wraps on narrow viewports instead of reserving height for a second
 * band.
 *
 * Because the actions live in this row, the `#actions` slot is rendered only when a page
 * fills it. A page passes the buttons themselves: the flex row here does the aligning, so
 * there is no need for an empty `<div>` to hold the layout open or a `justify-end` wrapper.
 *
 * A record-scoped page (a product's detail page) passes the record name as the `title`
 * rather than the page type: the sidebar already says which section you are in and the
 * subtitle says what kind of page it is, so the record is the one thing the band can say
 * that nothing else does. Those names can run long, hence `min-w-0` on the title column and
 * `break-words` on the heading: without both, a long name pushes the actions off the row
 * instead of wrapping. `shrink-0` keeps the actions at their natural width while the title
 * column absorbs it, and the heading drops to `text-xl` below `sm` for the same reason.
 * Truncating instead would be worse: a clipped name does not identify the record.
 *
 * `mb-6` sits on the band rather than coming from a `gap-y` on each page body, so a page can
 * space the elements below the header as it needs.
 */
withDefaults(defineProps<{
	/** The page type on a list or form page ("Categories"); the record's name on a record page. */
	title: string
	/** One prose line saying what the page is for. */
	subtitle?: string
}>(), { subtitle: '' })
</script>

<template>
	<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
		<div class="flex min-w-0 flex-1 items-center gap-3">
			<span class="h-9 w-1 shrink-0 rounded-full bg-primary"></span>
			<div class="min-w-0">
				<h1 class="break-words text-xl font-semibold leading-tight sm:text-2xl">{{ title }}</h1>
				<p v-if="subtitle"
				   class="mt-0.5 text-sm text-surface-400"
				>
					{{ subtitle }}
				</p>
			</div>
		</div>
		<div v-if="$slots.actions"
			 class="flex shrink-0 flex-wrap items-center gap-2"
		>
			<slot name="actions"/>
		</div>
	</div>
</template>
