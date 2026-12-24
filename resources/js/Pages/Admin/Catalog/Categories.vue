<script setup lang="ts">
import type {
	RowAction, SortOption
} from '@/types'
import {
	destroy, index
} from '@/routes/admin/categories'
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
import RowActions from '@/Components/RowActions.vue'
import SortSelect from '@/Components/SortSelect.vue'
import Tag from 'primevue/tag'
import axios from 'axios'
import { ref } from 'vue'
import { toErrorMessage } from '@/Helpers/Helpers'
import { useConfirm } from 'primevue/useconfirm'
import { useToast } from 'primevue/usetoast'

const categoryModalRef = ref<InstanceType<typeof CategoryModal> | null>(null)
const toast = useToast()
const confirm = useConfirm()

/** The row being edited, so its card can be replaced in place once the update succeeds. */
let editingIndex: number | null = null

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

function editCategory(category: Category, rowIndex: number) {
	editingIndex = rowIndex
	categoryModalRef.value?.showModal(category)
}

function successSubmit(action: 'create' | 'update', message: string, payload: Category) {
	if (action === 'create') {
		dt.loadData()
	}

	if (action === 'update' && editingIndex !== null) {
		dt.changeRowAt(editingIndex, payload)
		editingIndex = null
	}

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

/** Categories whose delete request is in flight; their row actions are disabled meanwhile. */
const deletingIds = ref<Set<number>>(new Set())

function deleteCategory(category: Category, rowIndex: number) {
	confirm.require({
		header: `Delete ${category.name}?`,
		message: 'This cannot be undone.',
		severity: 'danger',
		acceptProps: { label: 'Delete' },
		accept: () => {
			deletingIds.value.add(category.id)

			axios.delete(destroy.url(category.id))
				.then(() => {
					dt.flashThenRemoveRowAt(rowIndex, 'danger')

					toast.add({
						severity: 'success',
						summary: 'Success',
						detail: 'Category deleted.',
						life: 3000
					})
				})
				.catch(error => {
					toast.add({
						severity: 'error',
						summary: 'Error',
						detail: toErrorMessage(error),
						life: 3000
					})
				})
				.finally(() => {
					deletingIds.value.delete(category.id)
				})
		}
	})
}

/** Edit opens CategoryModal rather than navigating, so it is a `command`, not an `href`. */
function rowActions(item: Category, rowIndex: number): RowAction[] {
	return [
		{
			label: 'Edit',
			icon: 'fa-pen-to-square',
			command: () => editCategory(item, rowIndex)
		},
		{
			label: 'Delete',
			icon: 'fa-trash-can',
			severity: 'danger',
			visible: item.canDelete,
			command: () => deleteCategory(item, rowIndex)
		}
	]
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
				<template #item="{ item, index }">
					<div class="grid grid-cols-12 overflow-hidden rounded-xl border border-surface bg-surface-0/80 dark:bg-surface-900/60">
						<div class="col-span-12 flex min-w-0 flex-col gap-2 p-6 xl:col-span-10">
							<div class="flex flex-wrap items-center gap-3">
								<span class="break-words text-lg font-bold leading-tight text-primary">{{ item.name }}</span>
								<Tag :severity="item.is_active ? 'success' : 'secondary'"
									 :value="item.is_active ? 'Active' : 'Inactive'"
								/>
								<span class="text-sm text-muted-color">{{ item.products_count }} products</span>
							</div>
							<p v-if="item.description"
							   class="whitespace-pre-line break-words text-sm text-muted-color"
							>
								{{ item.description }}
							</p>
						</div>
						<div class="col-span-12 flex flex-col justify-center px-6 pb-6 xl:col-span-2 xl:pt-6">
							<RowActions :actions="rowActions(item, index)"
										:disabled="deletingIds.has(item.id)"
							/>
						</div>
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
