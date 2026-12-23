<script setup lang="ts">
import Button from 'primevue/button'
import { Head } from '@inertiajs/vue3'
import PageHeader from '@/Components/PageHeader.vue'
import ProductCreateModal from '@/Components/Admin/Catalog/ProductCreateModal.vue'
import { ref } from 'vue'
import { useToast } from 'primevue/usetoast'

const productCreateModalRef = ref<InstanceType<typeof ProductCreateModal> | null>(null)
const toast = useToast()

function addProduct() {
	productCreateModalRef.value?.showModal()
}

function successSubmit(message: string) {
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

		<ProductCreateModal ref="productCreateModalRef"
							@success-submit="successSubmit"
							@fail-submit="failSubmit"
		/>
	</div>
</template>
