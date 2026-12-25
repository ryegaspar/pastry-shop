<script setup lang="ts">
import {
	Head, Link, router
} from '@inertiajs/vue3'
import type {
	Price, Product, Variant
} from '@/types/catalog'
import Button from 'primevue/button'
import PageHeader from '@/Components/PageHeader.vue'
import PriceModal from '@/Components/Admin/Catalog/PriceModal.vue'
import ProductSummary from '@/Components/Admin/Catalog/ProductSummary.vue'
import ProductUpdateModal from '@/Components/Admin/Catalog/ProductUpdateModal.vue'
import VariantList from '@/Components/Admin/Catalog/VariantList.vue'
import VariantModal from '@/Components/Admin/Catalog/VariantModal.vue'
import { products } from '@/routes/admin'
import { ref } from 'vue'
import { useToast } from 'primevue/usetoast'

const props = defineProps<{ product: Product }>()

const priceModalRef = ref<InstanceType<typeof PriceModal> | null>(null)
const productUpdateModalRef = ref<InstanceType<typeof ProductUpdateModal> | null>(null)
const variantListRef = ref<InstanceType<typeof VariantList> | null>(null)
const variantModalRef = ref<InstanceType<typeof VariantModal> | null>(null)
const toast = useToast()

function editProduct() {
	productUpdateModalRef.value?.showModal(props.product)
}

function productUpdated(message: string) {
	router.reload({ only: [ 'product' ] })
	successToast(message)
}

function addVariant() {
	variantModalRef.value?.showModal()
}

function editVariant(variant: Variant) {
	variantModalRef.value?.showModal(variant)
}

function duplicateVariant(variant: Variant) {
	variantModalRef.value?.showDuplicateModal(variant)
}

function addPrice(variant: Variant) {
	priceModalRef.value?.showModal(variant)
}

function editPrice(variant: Variant, price: Price) {
	priceModalRef.value?.showModal(variant, price)
}

/** After a variant or a price is saved: either can change the list's order. */
function reloadVariants(message: string) {
	variantListRef.value?.reload()
	successToast(message)
}

function successToast(message: string) {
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
			<div class="flex flex-wrap items-center justify-between gap-3">
				<h2 class="text-lg font-semibold">Variants</h2>
				<Button aria-label="Add variant"
						@click.prevent="addVariant"
				>
					<font-awesome-icon icon="fa-plus-circle"
									   class="size-5 lg:mr-2"
					/>
					<span class="hidden lg:inline">Add variant</span>
				</Button>
			</div>
			<VariantList ref="variantListRef"
						 :product-id="product.id"
						 class="mt-4"
						 @edit="editVariant"
						 @duplicate="duplicateVariant"
						 @add-price="addPrice"
						 @edit-price="editPrice"
			/>
		</section>

		<ProductUpdateModal ref="productUpdateModalRef"
							@success-submit="productUpdated"
							@fail-submit="errorToast"
		/>
		<VariantModal ref="variantModalRef"
					  :product-id="product.id"
					  @success-submit="reloadVariants"
					  @fail-submit="errorToast"
		/>
		<PriceModal ref="priceModalRef"
					@success-submit="reloadVariants"
					@fail-submit="errorToast"
		/>
	</div>
</template>
