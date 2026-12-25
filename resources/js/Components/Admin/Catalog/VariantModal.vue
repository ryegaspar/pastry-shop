<script setup lang="ts">
import Button from 'primevue/button'
import Dialog from 'primevue/dialog'
import InputError from '@/Components/Form/InputError.vue'
import InputLabel from '@/Components/Form/InputLabel.vue'
import InputText from 'primevue/inputtext'
import NumberInput from '@/Components/Form/NumberInput.vue'
import Textarea from 'primevue/textarea'
import ToggleSwitch from 'primevue/toggleswitch'
import type { Variant } from '@/types/catalog'
import { ref } from 'vue'
import { store } from '@/routes/admin/products/variants'
import { update } from '@/routes/admin/variants'
import { useForm } from '@ryegaspar/wirevue'

/** What `VariantController::store()` and `::update()` both answer with. */
type VariantSaved = {
	message: string
	data: Variant
}

const props = defineProps<{
	/** The product a new variant is added to. */
	productId: number
}>()

defineExpose({
	showModal,
	showDuplicateModal,
	closeModal
})

const emit = defineEmits<{
	'success-submit': [message: string, payload: Variant]
	'fail-submit': [message: string]
}>()

const form = useForm<{
	name: string
	description: string | null
	is_active: boolean
	/** The first price, only when adding: in dollars here, sent in cents. */
	amount: number | null
	/** The first price's note, only when adding. */
	price_description: string | null
}>({
	name: '',
	description: null,
	is_active: true,
	amount: null,
	price_description: null
})

const show = ref(false)

/** The variant being edited, or null when adding. */
const editingId = ref<number | null>(null)

function submitForm() {
	if (form.processing || !form.isDirty) {
		return
	}

	const request = editingId.value === null
		? form.post<VariantSaved>(store.url(props.productId), {
			dataOverrides: {
				// Rounded because 19.99 * 100 is 1998.9999999999998, and the server takes whole cents.
				amount: form.amount === null ? null : Math.round(form.amount * 100)
			}
		})
		: form.put<VariantSaved>(update.url(editingId.value), {
			only: [
				'name', 'description', 'is_active'
			]
		})

	request
		.onSuccess(response => {
			closeModal()
			emit('success-submit', response.message, response.data)
		})
		.onFailure(error => {
			closeModal()
			emit('fail-submit', error.message)
		})
}

function showModal(variant: Variant | null = null) {
	form.reset()
	editingId.value = variant?.id ?? null

	if (variant) {
		form.setInitialData({
			name: variant.name,
			description: variant.description,
			is_active: variant.is_active
		})
	}

	show.value = true
}

/**
 * Opens the add form filled in from another variant. The name starts blank because it must be unique
 * within the product. The price's note is left out, since it describes the other variant's price.
 */
function showDuplicateModal(variant: Variant) {
	showModal()

	form.setInitialData({
		description: variant.description,
		is_active: variant.is_active,
		amount: variant.active_price === null ? null : variant.active_price / 100
	})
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
			<h3 class="text-lg">{{ editingId === null ? 'Add variant' : 'Edit variant' }}</h3>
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
							   placeholder="e.g. Large"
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
							  placeholder="e.g. Serves 8–12"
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
				<template v-if="editingId === null">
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
					<div>
						<InputLabel for="price_description"
									value="Note"
						/>
						<Textarea id="price_description"
								  v-model="form.price_description"
								  class="mt-1 w-full"
								  rows="2"
								  placeholder="e.g. 2027 increase"
						/>
						<InputError class="mt-1"
									:message="form.errors.price_description"
						/>
					</div>
				</template>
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
