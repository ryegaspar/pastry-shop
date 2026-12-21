<script setup lang="ts">
import {
	useDatatable, useFilters
} from '@ryegaspar/wirevue'
import Button from 'primevue/button'
import type { Category } from '@/types/catalog'
import CategoryModal from '@/Components/Admin/Catalog/CategoryModal.vue'
import DataViewList from '@/Components/DataViewList.vue'
import { Head } from '@inertiajs/vue3'
import InputText from 'primevue/inputtext'
import PageHeader from '@/Components/PageHeader.vue'
import Paginator from '@/Components/Paginator.vue'
import ReferenceSkeletonLoading from '@/Components/Admin/ReferenceSkeletonLoading.vue'
import type { SortOption } from '@/types'
import SortSelect from '@/Components/SortSelect.vue'
import Tag from 'primevue/tag'
import { index } from '@/routes/admin/categories'
import { ref } from 'vue'
import { useToast } from 'primevue/usetoast'

const categoryModalRef = ref<InstanceType<typeof CategoryModal> | null>(null)
const toast = useToast()

const dt = useDatatable<Category>(index, { sort: 'name' }, 'id')
const {
	dtLoading, dtTotalRecords,
	dtNumRows, dtData, rowEffectClass
} = dt

/** CategoryIndexQuery allows sorting on `name` and `created_at`. */
const sortOptions: SortOption[] = [
	{
		label: 'Name (A–Z)',
		value: 'name'
	},
	{
		label: 'Name (Z–A)',
		value: '-name'
	},
	{
		label: 'Newest first',
		value: '-created_at'
	},
	{
		label: 'Oldest first',
		value: 'created_at'
	}
]

/*
 * `default: null as string | null` rather than a bare null: the field type is inferred from the
 * default, and a bare null would type the search box's model as `null`.
 */
const filters = useFilters(dt, {
	search: {
		default: null as string | null,
		debounce: 500
	}
})

function addCategory() {
	categoryModalRef.value?.showModal()
}

function successSubmit(message: string) {
	dt.loadData()

	toast.add({
		severity: 'success',
		summary: 'Success',
		detail: message,
		life: 3000
	})
}

function failSubmit(message: string) {
	toast.add({
		severity: 'error',
		summary: 'Error',
		detail: message,
		life: 3000
	})
}
</script>

<template>
	<div>
		<Head title="Categories" />

		<PageHeader title="Categories">
			<template #actions>
				<Button aria-label="Add category"
						@click.prevent="addCategory"
				>
					<font-awesome-icon icon="fa-plus-circle"
									   class="size-5 lg:mr-2"
					/>
					<span class="hidden lg:inline">Add category</span>
				</Button>
			</template>
		</PageHeader>

		<div class="flex flex-col gap-4">
			<div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
				<InputText v-model="filters.values.search"
						   aria-label="Search categories"
						   class="w-full sm:w-72"
						   placeholder="Search by name"
						   type="search"
				/>
				<SortSelect :model-value="dt.dtParams.sort"
							:options="sortOptions"
							@update:model-value="sort => dt.change({ sort })"
				/>
			</div>
			<DataViewList :items="dtData"
						  :loading="dtLoading"
						  data-key="id"
						  :row-class="rowEffectClass"
						  empty-icon="fa-layer-group"
						  empty-message="No categories found"
			>
				<template #skeleton>
					<ReferenceSkeletonLoading />
				</template>
				<template #item="{ item }">
					<div class="flex min-w-0 flex-col gap-2 rounded-xl border border-surface bg-surface-0/80 p-6 dark:bg-surface-900/60">
						<div class="flex flex-wrap items-center gap-3">
							<span class="break-words text-lg font-bold leading-tight text-primary">{{ item.name }}</span>
							<Tag :severity="item.is_active ? 'success' : 'secondary'"
								 :value="item.is_active ? 'Active' : 'Inactive'"
							/>
						</div>
						<p v-if="item.description"
						   class="whitespace-pre-line break-words text-sm text-muted-color"
						>
							{{ item.description }}
						</p>
					</div>
				</template>
			</DataViewList>
		</div>
		<Paginator class="mt-4"
				   :dt-num-rows="dtNumRows"
				   :dt-page="dt.dtParams.page"
				   :dt-total-records="dtTotalRecords"
				   @change="dt.change($event)"
		/>

		<CategoryModal ref="categoryModalRef"
					   @success-submit="successSubmit"
					   @fail-submit="failSubmit"
		/>
	</div>
</template>
