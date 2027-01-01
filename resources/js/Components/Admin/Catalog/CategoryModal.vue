<script setup lang="ts">
import {
	store, update
} from '@/routes/admin/categories'
import Button from 'primevue/button'
import type { Category } from '@/types/catalog'
import Dialog from 'primevue/dialog'
import InputError from '@/Components/Form/InputError.vue'
import InputLabel from '@/Components/Form/InputLabel.vue'
import InputText from 'primevue/inputtext'
import NumberInput from '@/Components/Form/NumberInput.vue'
import Textarea from 'primevue/textarea'
import ToggleSwitch from 'primevue/toggleswitch'
import { ref } from 'vue'
import { useForm } from '@ryegaspar/wirevue'

/** What `CategoryController::store()` and `::update()` both answer with. */
type CategorySaved = {
	message: string
	data: Category
}

defineExpose({
	showModal,
	closeModal
})

const emit = defineEmits<{
	'success-submit': [action: 'create' | 'update', message: string, payload: Category]
	'fail-submit': [message: string]
}>()

const form = useForm<{
	name: string
	description: string | null
	position: number | null
	is_active: boolean
}>({
	name: '',
	description: null,
	position: null,
	is_active: true
})

const show = ref(false)

/** The category being edited, or null when creating. */
const editingId = ref<number | null>(null)

function submitForm() {
	if (form.processing || !form.isDirty) {
		return
	}

	const action = editingId.value === null ? 'create' : 'update'
	const request = editingId.value === null
		? form.post<CategorySaved>(store.url())
		: form.put<CategorySaved>(update.url(editingId.value))

	request
		.onSuccess(response => {
			closeModal()
			emit('success-submit', action, response.message, response.data)
		})
		.onFailure(error => {
			closeModal()
			emit('fail-submit', error.message)
		})
}

function showModal(category: Category | null = null) {
	form.reset()
	editingId.value = category?.id ?? null

	if (category) {
		form.setInitialData({
			name: category.name,
			description: category.description,
			position: category.position,
			is_active: category.is_active
		})
	}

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
	<Dialog :visible="show"
			modal
			:dismissable-mask="true"
			:style="{ width : '35rem' }"
			content-class="border-t border-surface"
			@update:visible="closeModal"
	>
		<template #header>
			<h3 class="text-lg">{{ editingId === null ? 'Create category' : 'Edit category' }}</h3>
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
					<InputLabel for="position"
								value="Position"
								:required="editingId !== null"
					/>
					<NumberInput v-model="form.position"
								 input-id="position"
								 class="mt-1 w-full"
								 :min="1"
								 :use-grouping="false"
					/>
					<p v-if="editingId === null"
					   class="mt-1 text-sm text-muted-color"
					>
						Where it goes on the menu. Leave blank to put it last.
					</p>
					<InputError class="mt-1"
								:message="form.errors.position"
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
			<div class="-mx-4 mt-4 flex justify-end border-t border-surface pr-4 pt-4">
				<Button label="Cancel"
						severity="secondary"
						type="button"
						:disabled="form.processing"
						@click.prevent="closeModal"
				/>
				<Button :label="editingId === null ? 'Create' : 'Save'"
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
