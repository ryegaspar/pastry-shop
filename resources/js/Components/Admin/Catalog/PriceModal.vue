<script setup lang="ts">
import type {
	Price, Variant
} from '@/types/catalog'
import Button from 'primevue/button'
import Dialog from 'primevue/dialog'
import InputError from '@/Components/Form/InputError.vue'
import InputLabel from '@/Components/Form/InputLabel.vue'
import NumberInput from '@/Components/Form/NumberInput.vue'
import Textarea from 'primevue/textarea'
import ToggleSwitch from 'primevue/toggleswitch'
import { ref } from 'vue'
import { store } from '@/routes/admin/variants/prices'
import { update } from '@/routes/admin/prices'
import { useForm } from '@ryegaspar/wirevue'

/** What `PriceController::store()` and `::update()` both answer with. */
type PriceSaved = {
	message: string
	data: Price
}

defineExpose({
	showModal,
	closeModal
})

const emit = defineEmits<{
	'success-submit': [message: string, payload: Price]
	'fail-submit': [message: string]
}>()

const form = useForm<{
	/** In dollars here, sent in cents. */
	amount: number | null
	description: string | null
	active: boolean
}>({
	amount: null,
	description: null,
	active: true
})

/** `autofocus` on InputNumber itself lands on its wrapper, which can't take focus. */
const focusedInput = { pcInputText: { root: { autofocus: true } } }

const show = ref(false)

/** The variant the price belongs to, or is added to. */
const variant = ref<Variant | null>(null)

/** The price being edited, or null when adding. */
const editing = ref<Price | null>(null)

function submitForm() {
	if (variant.value === null || form.processing || !form.isDirty) {
		return
	}

	const options = {
		dataOverrides: {
			// Rounded because 19.99 * 100 is 1998.9999999999998, and the server takes whole cents.
			amount: form.amount === null ? null : Math.round(form.amount * 100)
		}
	}

	const request = editing.value === null
		? form.post<PriceSaved>(store.url(variant.value.id), options)
		: form.put<PriceSaved>(update.url(editing.value.id), options)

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

/** Adds a price to the variant, or edits the one given. */
function showModal(payload: Variant, price: Price | null = null) {
	form.reset()
	variant.value = payload
	editing.value = price

	if (price) {
		form.setInitialData({
			amount: price.amount / 100,
			description: price.description,
			active: price.active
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
			<h3 class="min-w-0 break-words text-lg">
				{{ editing === null ? 'Add price to' : 'Edit price of' }} {{ variant?.name }}
			</h3>
		</template>
		<form class="flex flex-col"
			  @submit.prevent="submitForm"
		>
			<div class="mt-1 flex flex-col space-y-2 pb-4">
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
								 :pt="focusedInput"
					/>
					<InputError class="mt-1"
								:message="form.errors.amount"
					/>
				</div>
				<div>
					<InputLabel for="description"
								value="Note"
					/>
					<Textarea id="description"
							  v-model="form.description"
							  class="mt-1 w-full"
							  rows="2"
							  placeholder="e.g. 2027 increase"
					/>
					<InputError class="mt-1"
								:message="form.errors.description"
					/>
				</div>
				<div>
					<InputLabel for="active"
								value="Active"
					/>
					<ToggleSwitch v-model="form.active"
								  input-id="active"
								  class="mt-1"
								  :disabled="editing?.active"
					/>
					<p v-if="editing?.active"
					   class="text-sm text-muted-color"
					>
						Make another price active to switch this one off.
					</p>
					<InputError class="mt-1"
								:message="form.errors.active"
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
