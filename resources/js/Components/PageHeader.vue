<script setup lang="ts">
/*
 * The header of an admin page: its title, an optional subtitle, and buttons in `#actions`.
 *
 * A page about one record uses the record's name as the title. Long names wrap, so they
 * never push the buttons off the row.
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
