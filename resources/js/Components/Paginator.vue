<script setup lang="ts">
import type { PageState } from 'primevue/paginator'
import Paginator from 'primevue/paginator'
import { computed } from 'vue'

const props = defineProps<{
	dtNumRows: number
	/**
	 * `useDatatable`'s `dtTotalRecords` is null until the first response lands, so the prop is
	 * nullable and {@link totalRecords} coalesces it. PrimeVue's own `totalRecords` takes
	 * `number | undefined`.
	 */
	dtTotalRecords: number | null
	dtPage: number
}>()

defineEmits<{ change: [event: PageState] }>()

/*
 * PrimeVue's Paginator keeps its own `d_first` and only re-reads the `first` prop when that prop
 * changes, so an unbound paginator drifts from the table: the composable resets to page 1 on a
 * sort or filter and refetches, while the paginator goes on highlighting whatever page you were
 * looking at. Driving `first` off the composable's own page number keeps the two in step.
 */
const first = computed(() => (props.dtPage - 1) * props.dtNumRows)

/** Null reads as 0 everywhere it is used, which is what PrimeVue already did with it. */
const totalRecords = computed(() => props.dtTotalRecords ?? 0)
</script>
<template>
	<Paginator :first="first"
			   :rows="dtNumRows"
			   :totalRecords="totalRecords"
			   :rowsPerPageOptions="[25, 50, 100, 500]"
			   @page="$emit('change', $event)"
	>
		<template #start="{state}">
			Showing {{ totalRecords === 0 ? 0 : state.first + 1 }} -
			{{ (state.first + state.rows) >= totalRecords ? totalRecords : (state.first + state.rows) }} of
			{{ totalRecords }}
		</template>
		<template #end></template>
	</Paginator>
</template>
