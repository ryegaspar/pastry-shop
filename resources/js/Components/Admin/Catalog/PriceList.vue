<script setup lang="ts">
/*
 * One variant's price history. The prices are shown in the order given, which is newest first as the
 * server sends them. Edit is only announced: the page owns its dialog. Delete is done here, then
 * announced for the list to be reloaded, as it can change which price is active.
 */
import {
	toCurrencyFromCents, toErrorMessage, toShortDate
} from '@/Helpers/Helpers'
import type { Price } from '@/types/catalog'
import type { RowAction } from '@/types'
import RowActions from '@/Components/RowActions.vue'
import Tag from 'primevue/tag'
import axios from 'axios'
import { destroy } from '@/routes/admin/prices'
import { ref } from 'vue'
import { useConfirm } from 'primevue/useconfirm'
import { useToast } from 'primevue/usetoast'

const props = defineProps<{
	prices: readonly Price[]
	/** Named in the delete confirm, so it is clear whose price goes. */
	variantName: string
	/** Disables every price's actions, for while the variant is being deleted. */
	disabled?: boolean
}>()

const emit = defineEmits<{
	edit: [price: Price]
	deleted: []
}>()

const toast = useToast()
const confirm = useConfirm()

/** Prices being deleted. A deleted one stays here, so its actions are off until the reload drops it. */
const deletingIds = ref<Set<number>>(new Set())

function deletePrice(price: Price) {
	confirm.require({
		header: `Delete ${toCurrencyFromCents(price.amount)} from ${props.variantName}?`,
		message: price.active
			? 'This is the current price. The newest remaining price becomes active.'
			: 'This removes it from the price history.',
		severity: 'danger',
		acceptProps: { label: 'Delete' },
		accept: () => {
			deletingIds.value.add(price.id)

			axios.delete(destroy.url(price.id))
				.then(() => {
					toast.add({
						severity: 'success',
						summary: 'Success',
						detail: 'Price deleted.',
						life: 3000
					})
					emit('deleted')
				})
				.catch(error => {
					deletingIds.value.delete(price.id)
					toast.add({
						severity: 'error',
						summary: 'Error',
						detail: toErrorMessage(error),
						life: 3000
					})
				})
		}
	})
}

function priceActions(price: Price): RowAction[] {
	return [
		{
			label: 'Edit',
			icon: 'fa-pen-to-square',
			command: () => emit('edit', price)
		},
		{
			label: 'Delete',
			icon: 'fa-trash-can',
			severity: 'danger',
			visible: price.canDelete,
			command: () => deletePrice(price)
		}
	]
}
</script>

<template>
	<ul class="flex flex-col">
		<li v-for="price in prices"
			:key="price.id"
			class="flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-surface py-2 text-sm first:border-t-0"
		>
			<span class="w-20 shrink-0 font-semibold">{{ toCurrencyFromCents(price.amount) }}</span>
			<span class="w-28 shrink-0 text-muted-color">{{ toShortDate(price.created_at) }}</span>
			<Tag v-if="price.active"
				 severity="success"
				 value="Active"
			/>
			<span v-if="price.description"
				  class="min-w-0 flex-1 whitespace-pre-line break-words text-muted-color"
			>
				{{ price.description }}
			</span>
			<RowActions :actions="priceActions(price)"
						class="ml-auto"
						:disabled="disabled || deletingIds.has(price.id)"
			/>
		</li>
	</ul>
</template>
