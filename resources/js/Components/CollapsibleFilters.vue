<script setup lang="ts">
/*
 * The filter panel above a list: a header that toggles the body, an "N active" badge, and a Clear
 * button that emits back to the page.
 *
 * It holds no filter state of its own: `useFilters` from @ryegaspar/wirevue owns the values, the
 * debounce and the reload.
 *
 * `activeCount` should count the filters changed from their defaults. wirevue's own `activeCount`
 * counts filters carrying a value, which is the same thing only while every default is empty.
 *
 * The body collapses with a grid-template-rows transition rather than max-height, so the panel
 * animates to its real height whatever the field count.
 */
import {
	computed, ref, useId
} from 'vue'
import Button from 'primevue/button'

const props = withDefaults(defineProps<{
	/** Open by default, so what the list is filtered by is in view. */
	defaultOpen?: boolean
	activeCount?: number
}>(), {
	defaultOpen: true,
	activeCount: 0
})

const emit = defineEmits<{ clear: [] }>()

// Seed the initial state once from the caller's policy; the user toggles freely afterward.
const open = ref(props.defaultOpen)

const panelId = useId()

const hasActiveFilters = computed(() => props.activeCount > 0)
</script>

<template>
	<div class="mb-4 overflow-hidden rounded-xl border border-surface bg-surface-0/80 dark:bg-surface-900/60">
		<div class="flex items-center gap-3 px-6 py-4">
			<button :aria-controls="panelId"
					:aria-expanded="open"
					type="button"
					class="flex flex-1 cursor-pointer items-center gap-3 text-left"
					@click="open = !open"
			>
				<font-awesome-icon icon="fa-filter"
								   class="text-muted-color"
				/>
				<span class="text-lg font-bold">Filters</span>
				<span v-if="hasActiveFilters"
					  class="rounded-full bg-primary/15 px-2 py-0.5 text-sm font-semibold text-primary"
				>
					{{ activeCount }} active
				</span>
				<font-awesome-icon :class="{ 'rotate-180': open }"
								   icon="fa-chevron-down"
								   class="ml-auto text-muted-color transition-transform duration-300"
				/>
			</button>
			<Button v-if="hasActiveFilters"
					label="Clear"
					severity="secondary"
					size="small"
					text
					@click="emit('clear')"
			/>
		</div>
		<div :id="panelId"
			 :class="open ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
			 class="grid transition-[grid-template-rows] duration-300 ease-out"
		>
			<div class="overflow-hidden">
				<div :class="open ? 'opacity-100' : 'opacity-0'"
					 :inert="!open"
					 class="grid grid-cols-1 gap-4 px-6 pb-5 transition-opacity duration-200 sm:grid-cols-2 xl:grid-cols-3"
				>
					<slot/>
				</div>
			</div>
		</div>
	</div>
</template>
