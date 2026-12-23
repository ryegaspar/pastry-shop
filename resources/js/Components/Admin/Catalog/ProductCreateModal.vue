<script setup lang="ts">
import type {
	CategoryOption, Product
} from '@/types/catalog'
import Button from 'primevue/button'
import Dialog from 'primevue/dialog'
import ImageAttachment from '@/Components/Form/ImageAttachment.vue'
import InputError from '@/Components/Form/InputError.vue'
import InputLabel from '@/Components/Form/InputLabel.vue'
import InputText from 'primevue/inputtext'
import NumberInput from '@/Components/Form/NumberInput.vue'
import Select from 'primevue/select'
import Textarea from 'primevue/textarea'
import ToggleSwitch from 'primevue/toggleswitch'
import axios from 'axios'
import { categories as categoryOptionsRoute } from '@/routes/admin/options'
import { ref } from 'vue'
import { store } from '@/routes/admin/products'
import { useForm } from '@ryegaspar/wirevue'

/** What `ProductController::store()` answers with. */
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
	is_active: boolean
	image: File | null
	serves: string | null
	/** In dollars here, sent in cents. */
	amount: number | null
}>({
	category_id: null,
	name: '',
	description: null,
	is_active: true,
	image: null,
	serves: null,
	amount: null
})

/*
 * An attached image makes the request multipart, where a boolean arrives as the string "true",
 * which Laravel's `boolean` rule rejects. It accepts 1 and 0 either way.
 */
form.transform(data => ({
	...data,
	is_active: data.is_active ? 1 : 0
}))

const show = ref(false)
const categoryOptions = ref<CategoryOption[]>([])
const loadingCategories = ref(false)
const categoriesFailed = ref(false)

/** Runs on every open, so a category added since the last one is listed. */
async function loadCategories() {
	loadingCategories.value = true
	categoriesFailed.value = false

	try {
		const response = await axios.get<{ data: CategoryOption[] }>(categoryOptionsRoute.url())

		categoryOptions.value = response.data.data
	} catch {
		categoriesFailed.value = true
	} finally {
		loadingCategories.value = false
	}
}

function submitForm() {
	if (form.processing || !form.isDirty) {
		return
	}

	form.post<ProductSaved>(store.url(), {
		dataOverrides: {
			// Rounded because 19.99 * 100 is 1998.9999999999998, and the server takes whole cents.
			amount: form.amount === null ? null : Math.round(form.amount * 100)
		}
	})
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
	<Dialog v-model:visible="show"
			modal
			:dismissable-mask="true"
			:style="{ width : '35rem' }"
			content-class="border-t border-surface"
			@hide="closeModal"
	>
		<template #header>
			<h3 class="text-lg">Create product</h3>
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
									 input-id="image"
									 class="mt-1"
									 :error="form.errors.image"
									 :disabled="form.processing"
					/>
				</div>
				<div class="grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-4">
					<div>
						<InputLabel for="serves"
									value="Serves"
						/>
						<InputText id="serves"
								   v-model="form.serves"
								   type="text"
								   class="mt-1 w-full"
								   placeholder="e.g. 4–6"
						/>
						<InputError class="mt-1"
									:message="form.errors.serves"
						/>
					</div>
					<div>
						<InputLabel for="amount"
									value="Price"
									required
						/>
						<NumberInput v-model="form.amount"
									 input-id="amount"
									 class="mt-1 w-full"
									 mode="currency"
									 currency="USD"
									 locale="en-US"
									 :min="0"
									 placeholder="$0.00"
						/>
						<InputError class="mt-1"
									:message="form.errors.amount"
						/>
					</div>
				</div>
			</div>
			<div class="-mx-4 mt-4 flex justify-end border-t border-surface pr-4 pt-4">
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
