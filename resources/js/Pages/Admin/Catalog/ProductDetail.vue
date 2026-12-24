<script setup lang="ts">
import {
	Head, Link, router
} from '@inertiajs/vue3'
import PageHeader from '@/Components/PageHeader.vue'
import type { Product } from '@/types/catalog'
import ProductSummary from '@/Components/Admin/Catalog/ProductSummary.vue'
import ProductUpdateModal from '@/Components/Admin/Catalog/ProductUpdateModal.vue'
import { products } from '@/routes/admin'
import { ref } from 'vue'
import { useToast } from 'primevue/usetoast'

const props = defineProps<{ product: Product }>()

const productUpdateModalRef = ref<InstanceType<typeof ProductUpdateModal> | null>(null)
const toast = useToast()

function editProduct() {
	productUpdateModalRef.value?.showModal(props.product)
}

function productUpdated(message: string) {
	router.reload({ only: [ 'product' ] })

	toast.add({
		severity: 'success',
		summary: 'Success',
		detail: message,
		life: 3000
	})
}

function errorToast(message: string) {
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
		<Head :title="product.name" />

		<PageHeader :title="product.name"
					subtitle="The product and its variants."
		>
			<template #actions>
				<Link class="p-button p-button-secondary"
					  :href="products.url()"
				>
					<font-awesome-icon icon="fa-chevron-left"
									   class="mr-2 size-3"
					/>
					Products
				</Link>
			</template>
		</PageHeader>

		<ProductSummary :product="product"
						@edit="editProduct"
		/>

		<section class="mt-8">
			<h2 class="text-lg font-semibold">Variants</h2>
		</section>

		<ProductUpdateModal ref="productUpdateModalRef"
							@success-submit="productUpdated"
							@fail-submit="errorToast"
		/>
	</div>
</template>
