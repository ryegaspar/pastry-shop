<script setup lang="ts">
import Button from 'primevue/button'
import Dialog from 'primevue/dialog'
import ImageAttachment from '@/Components/Form/ImageAttachment.vue'
import InputError from '@/Components/Form/InputError.vue'
import InputLabel from '@/Components/Form/InputLabel.vue'
import InputText from 'primevue/inputtext'
import NumberInput from '@/Components/Form/NumberInput.vue'
import type { Product } from '@/types/catalog'
import Select from 'primevue/select'
import Textarea from 'primevue/textarea'
import ToggleSwitch from 'primevue/toggleswitch'
import { ref } from 'vue'
import { update } from '@/routes/admin/products'
import useCategoryOptions from '@/Composables/useCategoryOptions'
import { useForm } from '@ryegaspar/wirevue'

/** What `ProductController::update()` answers with. */
type ProductSaved = {
	message: string
	data: Product
}

defineExpose({
	showModal,
	closeModal
})

const emit = defineEmits<{
	'success-submit': [message: string, payload: Product]
	'fail-submit': [message: string]
}>()

const form = useForm<{
	category_id: number | null
	name: string
	description: string | null
	position: number | null
	is_active: boolean
	/** A newly picked file; the saved image is `existingImage`. */
	image: File | null
	/** True when the saved image was cleared without picking another. */
	remove_image: boolean
}>({
	category_id: null,
	name: '',
	description: null,
	position: null,
	is_active: true,
	image: null,
	remove_image: false
})

/*
 * An attached image makes the request multipart, where a boolean arrives as the string "true",
 * which Laravel's `boolean` rule rejects. It accepts 1 and 0 either way.
 */
form.transform(data => ({
	...data,
	is_active: data.is_active ? 1 : 0,
	remove_image: data.remove_image ? 1 : 0
}))

const show = ref(false)
const editingId = ref<number | null>(null)

/** The preview URL of the image the product already has. */
const existingImage = ref<string | null>(null)

const {
	categoryOptions, loadingCategories,
	categoriesFailed, loadCategories
} = useCategoryOptions()

function submitForm() {
	if (form.processing || !form.isDirty || editingId.value === null) {
		return
	}

	form.put<ProductSaved>(update.url(editingId.value))
		.onSuccess(response => {
			closeModal()
			emit('success-submit', response.message, response.data)
		})
		.onFailure(error => {
			closeModal()
			emit('fail-submit', error.message)
		})
}

function showModal(product: Product) {
	form.reset()
	form.setInitialData({
		category_id: product.category.id,
		name: product.name,
		description: product.description,
		position: product.position,
		is_active: product.is_active
	})
	editingId.value = product.id
	existingImage.value = product.preview_url
	// On every open, so a category added since the last one is listed.
	loadCategories()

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
			<h3 class="text-lg">Edit product</h3>
		</template>
		<form class="flex flex-col"
			  @submit.prevent="submitForm"
		>
			<div class="mt-1 flex flex-col space-y-2 pb-4">
				<div>
					<InputLabel id="category_label"
								value="Category"
								required
					/>
					<Select v-model="form.category_id"
							aria-labelledby="category_label"
							:options="categoryOptions"
							option-label="name"
							option-value="id"
							placeholder="Select a category"
							class="mt-1 w-full"
							:loading="loadingCategories"
					/>
					<InputError class="mt-1"
								:message="categoriesFailed ? 'The categories could not be loaded. Close this and try again.' : form.errors.category_id"
					/>
				</div>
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
								required
					/>
					<NumberInput v-model="form.position"
								 input-id="position"
								 class="mt-1 w-full"
								 :min="1"
								 :use-grouping="false"
					/>
					<InputError class="mt-1"
								:message="form.errors.position"
					/>
				</div>
				<div>
					<InputLabel for="is_active"
								value="Available"
					/>
					<ToggleSwitch v-model="form.is_active"
								  input-id="is_active"
								  class="mt-1"
					/>
					<InputError class="mt-1"
								:message="form.errors.is_active"
					/>
				</div>
				<div>
					<InputLabel for="image"
								value="Image"
					/>
					<ImageAttachment v-model:file="form.image"
									 v-model:remove="form.remove_image"
									 input-id="image"
									 :existing="existingImage"
									 class="mt-1"
									 :error="form.errors.image ?? form.errors.remove_image"
									 :disabled="form.processing"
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
				<Button label="Save"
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
