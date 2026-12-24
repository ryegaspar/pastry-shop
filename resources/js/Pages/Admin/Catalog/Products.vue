<script setup lang="ts">
import {
	useDatatable, useFilters
} from '@ryegaspar/wirevue'
import Button from 'primevue/button'
import DataViewList from '@/Components/DataViewList.vue'
import { Head } from '@inertiajs/vue3'
import PageHeader from '@/Components/PageHeader.vue'
import Paginator from '@/Components/Paginator.vue'
import type { Product } from '@/types/catalog'
import ProductCreateModal from '@/Components/Admin/Catalog/ProductCreateModal.vue'
import ProductFilter from '@/Components/Admin/Catalog/ProductFilter.vue'
import ReferenceSkeletonLoading from '@/Components/Admin/ReferenceSkeletonLoading.vue'
import type { SortOption } from '@/types'
import SortSelect from '@/Components/SortSelect.vue'
import Tag from 'primevue/tag'
import { index } from '@/routes/admin/products'
import { ref } from 'vue'
import { toPriceRangeFromCents } from '@/Helpers/Helpers'
import { useToast } from 'primevue/usetoast'

const productCreateModalRef = ref<InstanceType<typeof ProductCreateModal> | null>(null)
const toast = useToast()

const dt = useDatatable<Product>(index, { sort: 'name' }, 'id')
const {
	dtLoading, dtTotalRecords,
	dtNumRows, dtData, rowEffectClass
} = dt

/** ProductIndexQuery allows sorting on `name` and `created_at`. */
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
 * `null as <T> | null` rather than a bare null: the field type is inferred from the default, and a
 * bare null would type the control's model as `null`.
 */
const filters = useFilters(dt, {
	search: {
		default: null as string | null,
		debounce: 500
	},
	category: { default: null as number | null },
	is_active: { default: null as 0 | 1 | null }
})

function addProduct() {
	productCreateModalRef.value?.showModal()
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
		<Head title="Products" />

		<PageHeader title="Products">
			<template #actions>
				<Button aria-label="Add product"
						@click.prevent="addProduct"
				>
					<font-awesome-icon icon="fa-plus-circle"
									   class="size-5 lg:mr-2"
					/>
					<span class="hidden lg:inline">Add product</span>
				</Button>
			</template>
		</PageHeader>

		<ProductFilter v-model:filters="filters"
					   :active-count="filters.activeCount"
		/>
		<div class="flex flex-col gap-4">
			<SortSelect :model-value="dt.dtParams.sort"
						:options="sortOptions"
						@update:model-value="sort => dt.change({ sort })"
			/>
			<DataViewList :items="dtData"
						  :loading="dtLoading"
						  data-key="id"
						  :row-class="rowEffectClass"
						  empty-icon="fa-bread-slice"
						  empty-message="No products found"
			>
				<template #skeleton>
					<ReferenceSkeletonLoading leading="avatar" />
				</template>
				<template #item="{ item }">
					<div class="flex flex-col gap-4 rounded-xl border border-surface bg-surface-0/80 p-6 sm:flex-row sm:items-center dark:bg-surface-900/60">
						<div class="flex min-w-0 flex-1 items-center gap-4">
							<img v-if="item.preview_url"
								 :src="item.preview_url"
								 alt=""
								 class="size-16 shrink-0 rounded-lg object-cover"
							/>
							<div v-else
								 class="flex size-16 shrink-0 items-center justify-center rounded-lg bg-surface-100 text-muted-color dark:bg-surface-800"
							>
								<font-awesome-icon icon="fa-bread-slice"
												   class="size-6"
								/>
							</div>
							<div class="flex min-w-0 flex-col gap-1">
								<div class="flex flex-wrap items-center gap-3">
									<span class="min-w-0 break-words text-lg font-bold leading-tight text-primary">{{ item.name }}</span>
									<Tag :severity="item.is_active ? 'success' : 'secondary'"
										 :value="item.is_active ? 'Available' : 'Unavailable'"
									/>
								</div>
								<span class="text-sm text-muted-color">{{ item.category.name }}</span>
							</div>
						</div>
						<span class="shrink-0 text-lg font-semibold">{{ toPriceRangeFromCents(item.price) }}</span>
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

		<ProductCreateModal ref="productCreateModalRef"
							@success-submit="successSubmit"
							@fail-submit="failSubmit"
		/>
	</div>
</template>
