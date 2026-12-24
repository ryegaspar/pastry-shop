<script setup lang="ts">
import CollapsibleFilters from '@/Components/CollapsibleFilters.vue'
import type { FilterModel } from '@/types'
import InputError from '@/Components/Form/InputError.vue'
import InputLabel from '@/Components/Form/InputLabel.vue'
import InputText from 'primevue/inputtext'
import Select from 'primevue/select'
import { onMounted } from 'vue'
import useCategoryOptions from '@/Composables/useCategoryOptions'

const filters = defineModel<FilterModel<{
	search: string | null
	category: number | null
	is_active: 0 | 1 | null
}>>('filters', { required: true })

withDefaults(defineProps<{ activeCount?: number }>(), { activeCount: 0 })

const {
	categoryOptions, loadingCategories,
	categoriesFailed, loadCategories
} = useCategoryOptions()

const availableOptions: { label: string, value: 0 | 1 }[] = [
	{
		label: 'Yes',
		value: 1
	},
	{
		label: 'No',
		value: 0
	}
]

onMounted(loadCategories)
</script>

<template>
	<CollapsibleFilters :active-count="activeCount"
						@clear="filters.reset()"
	>
		<div>
			<InputLabel for="filter_search"
						value="Search"
			/>
			<InputText id="filter_search"
					   v-model="filters.values.search"
					   type="search"
					   class="mt-1 w-full"
					   placeholder="Search by name"
			/>
		</div>
		<div>
			<InputLabel id="filter_category_label"
						value="Category"
			/>
			<Select v-model="filters.values.category"
					aria-labelledby="filter_category_label"
					:options="categoryOptions"
					option-label="name"
					option-value="id"
					placeholder="All"
					class="mt-1 w-full"
					:loading="loadingCategories"
					show-clear
			/>
			<InputError class="mt-1"
						:message="categoriesFailed ? 'The categories could not be loaded. Reload the page to try again.' : undefined"
			/>
		</div>
		<div>
			<InputLabel id="filter_available_label"
						value="Available"
			/>
			<Select v-model="filters.values.is_active"
					aria-labelledby="filter_available_label"
					:options="availableOptions"
					option-label="label"
					option-value="value"
					placeholder="All"
					class="mt-1 w-full"
					show-clear
			/>
		</div>
	</CollapsibleFilters>
</template>
