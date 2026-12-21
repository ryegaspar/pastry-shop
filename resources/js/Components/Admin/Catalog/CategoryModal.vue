<script setup lang="ts">
import Button from 'primevue/button'
import type { Category } from '@/types/catalog'
import Dialog from 'primevue/dialog'
import InputError from '@/Components/Form/InputError.vue'
import InputLabel from '@/Components/Form/InputLabel.vue'
import InputText from 'primevue/inputtext'
import Textarea from 'primevue/textarea'
import ToggleSwitch from 'primevue/toggleswitch'
import { ref } from 'vue'
import { store } from '@/routes/admin/categories'
import { useForm } from '@ryegaspar/wirevue'

/** What `CategoryController::store()` answers with. */
type CategorySaved = {
	message: string
	data: Category
}

defineExpose({
	showModal,
	closeModal
})

const emit = defineEmits<{
	'success-submit': [message: string, payload: Category]
	'fail-submit': [message: string]
}>()

const form = useForm<{
	name: string
	description: string | null
	is_active: boolean
}>({
	name: '',
	description: null,
	is_active: true
})

const show = ref(false)

function submitForm() {
	if (form.processing || !form.isDirty) {
		return
	}

	form.post<CategorySaved>(store.url())
		.onSuccess(response => {
			closeModal()
			emit('success-submit', response.message, response.data)
		})
		.onFailure(error => {
			closeModal()
			emit('fail-submit', error.message)
		})
}

function showModal() {
	form.reset()
	show.value = true
}

function closeModal() {
	if (form.processing) {
		return
	}

	show.value = false
}
</script>

<template>
	<Dialog v-model:visible="show"
			modal
			:dismissable-mask="true"
			:style="{ width : '35rem' }"
			content-class="border-t border-surface-500"
			@hide="closeModal"
	>
		<template #header>
			<h3 class="text-lg">Create Category</h3>
		</template>
		<form class="flex flex-col"
			  @submit.prevent="submitForm"
		>
			<div class="mt-1 flex flex-col space-y-2 pb-4">
				<div>
					<InputLabel for="name"
								value="Name"
								required
					/>
					<InputText id="name"
							   v-model="form.name"
							   type="text"
							   class="mt-1 w-full"
							   required
							   autofocus
							   placeholder="name"
					/>
					<InputError class="mt-1"
								:message="form.errors.name"
					/>
				</div>
				<div>
					<InputLabel for="description"
								value="Description"
					/>
					<Textarea id="description"
							  v-model="form.description"
							  class="mt-1 w-full"
							  rows="3"
					/>
					<InputError class="mt-1"
								:message="form.errors.description"
					/>
				</div>
				<div>
					<InputLabel for="is_active"
								value="Active"
					/>
					<ToggleSwitch v-model="form.is_active"
								  input-id="is_active"
								  class="mt-1"
					/>
					<InputError class="mt-1"
								:message="form.errors.is_active"
					/>
				</div>
			</div>
			<div class="-mx-4 mt-4 flex justify-end border-t-2 border-surface-600 pr-4 pt-4">
				<Button label="Cancel"
						severity="secondary"
						type="button"
						:disabled="form.processing"
						@click.prevent="closeModal"
				/>
				<Button label="Create"
						type="submit"
						class="ml-2"
						:disabled="!form.isDirty"
						:loading="form.processing"
				>
					<template #loadingicon>
						<font-awesome-icon icon="fa-circle-notch"
										   class="size-4 animate-spin"
						/>
					</template>
				</Button>
			</div>
		</form>
	</Dialog>
</template>
