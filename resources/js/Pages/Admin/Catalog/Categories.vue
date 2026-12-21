<script setup lang="ts">
import Button from 'primevue/button'
import CategoryModal from '@/Components/Admin/Catalog/CategoryModal.vue'
import { Head } from '@inertiajs/vue3'
import PageHeader from '@/Components/PageHeader.vue'
import { ref } from 'vue'
import { useToast } from 'primevue/usetoast'

const categoryModalRef = ref<InstanceType<typeof CategoryModal> | null>(null)
const toast = useToast()

function addCategory() {
	categoryModalRef.value?.showModal()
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
		<Head title="Categories" />

		<PageHeader title="Categories">
			<template #actions>
				<Button @click.prevent="addCategory">
					<font-awesome-icon icon="fa-plus-circle"
									   class="size-5 lg:mr-2"
					/>
					<span class="hidden lg:inline">Add category</span>
				</Button>
			</template>
		</PageHeader>

		<CategoryModal ref="categoryModalRef"
					   @success-submit="successSubmit"
					   @fail-submit="failSubmit"
		/>
	</div>
</template>
