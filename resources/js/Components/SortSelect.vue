<script setup lang="ts">
/*
 * The sort control for a card-style list page, which has no column headers to click.
 *
 * Option values are written the way the back end reads them (`-created_at`), so a page binds
 * it straight to the datatable with no local state:
 *
 *     <SortSelect :model-value="dt.dtParams.sort"
 *                 :options="sortOptions"
 *                 @update:model-value="sort => dt.change({ sort })"
 *     />
 *
 * Offer only sorts the page's query allows (`allowedSorts`); anything else is ignored by the
 * server and the list silently keeps its old order.
 */
import Select from 'primevue/select'
import type { SortOption } from '@/types'
import { useId } from 'vue'

defineProps<{ options: SortOption[] }>()

const sort = defineModel<string>({ required: true })

/*
 * Select renders a `role="combobox"` span, not an input, so a `<label for>` would point at
 * nothing. The label is tied to it by `aria-labelledby` instead.
 */
const labelId = useId()
</script>

<template>
	<div class="flex items-center justify-end gap-2">
		<span :id="labelId"
			  class="shrink-0 text-sm font-semibold text-muted-color"
		>
			Sort by
		</span>
		<Select v-model="sort"
				:aria-labelledby="labelId"
				:options="options"
				option-label="label"
				option-value="value"
				class="w-full sm:w-56"
		/>
	</div>
</template>
