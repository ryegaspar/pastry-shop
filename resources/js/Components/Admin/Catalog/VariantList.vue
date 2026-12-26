<script setup lang="ts">
/*
 * A product's variants, cheapest first as the server sends them, each with its price history, closed
 * until asked for and open for one variant at a time so every price on screen is that variant's. A
 * product has only a few, so they load all at once: no paging, sorting or filters. Edit,
 * Duplicate, Add price and a price's Edit are only announced: the page owns their dialogs and calls
 * `reload` once one saves.
 */
import type {
	Price, Variant
} from '@/types/catalog'
import {
	onMounted, ref
} from 'vue'
import {
	toCurrencyFromCents, toErrorMessage
} from '@/Helpers/Helpers'
import Button from 'primevue/button'
import PriceList from '@/Components/Admin/Catalog/PriceList.vue'
import ReferenceSkeletonLoading from '@/Components/Admin/ReferenceSkeletonLoading.vue'
import type { RowAction } from '@/types'
import RowActions from '@/Components/RowActions.vue'
import Tag from 'primevue/tag'
import axios from 'axios'
import { destroy } from '@/routes/admin/variants'
import { index } from '@/routes/admin/products/variants'
import { useConfirm } from 'primevue/useconfirm'
import { useToast } from 'primevue/usetoast'

const props = defineProps<{ productId: number }>()

const emit = defineEmits<{
	edit: [variant: Variant]
	duplicate: [variant: Variant]
	'add-price': [variant: Variant]
	'edit-price': [variant: Variant, price: Price]
}>()

/** For the page to call after it saves a variant or a price. */
defineExpose({ reload: loadVariants })

const toast = useToast()
const confirm = useConfirm()

/** Null until the first load succeeds. A reload keeps the current list on screen meanwhile. */
const variants = ref<Variant[] | null>(null)
const loadFailed = ref(false)

/** Loads are numbered, so an answer that arrives after a newer one is ignored. */
let lastStarted = 0
let lastAnswered = 0

async function loadVariants() {
	const load = ++lastStarted

	loadFailed.value = false

	const loaded = await axios.get<{ data: Variant[] }>(index.url(props.productId))
		.then(response => response.data.data)
		.catch(() => null)

	if (load < lastAnswered) {
		return
	}

	lastAnswered = load
	loadFailed.value = loaded === null
	variants.value = loaded ?? variants.value
}

/** Variants being deleted; their actions stay disabled until the list has reloaded without them. */
const deletingIds = ref<Set<number>>(new Set())

function deleteVariant(variant: Variant) {
	confirm.require({
		header: `Delete ${variant.name}?`,
		message: 'This also deletes its price history.',
		severity: 'danger',
		acceptProps: { label: 'Delete' },
		accept: () => {
			deletingIds.value.add(variant.id)

			axios.delete(destroy.url(variant.id))
				.then(() => {
					toast.add({
						severity: 'success',
						summary: 'Success',
						detail: 'Variant deleted.',
						life: 3000
					})

					// The whole list, because the variant left behind may now be the only one.
					return loadVariants()
				})
				.catch(error => {
					toast.add({
						severity: 'error',
						summary: 'Error',
						detail: toErrorMessage(error),
						life: 3000
					})
				})
				.finally(() => {
					deletingIds.value.delete(variant.id)
				})
		}
	})
}

/** The variant whose price history is open. Kept through a reload, so it stays open after a save. */
const openHistoryId = ref<number | null>(null)

function toggleHistory(variant: Variant) {
	openHistoryId.value = openHistoryId.value === variant.id ? null : variant.id
}

function variantActions(variant: Variant): RowAction[] {
	return [
		{
			label: 'Edit',
			icon: 'fa-pen-to-square',
			command: () => emit('edit', variant)
		},
		{
			label: 'Duplicate',
			icon: 'fa-clone',
			command: () => emit('duplicate', variant)
		},
		{
			label: 'Delete',
			icon: 'fa-trash-can',
			severity: 'danger',
			visible: variant.canDelete,
			command: () => deleteVariant(variant)
		}
	]
}

onMounted(loadVariants)
</script>

<template>
	<div class="flex flex-col gap-4">
		<div v-if="loadFailed"
			 class="flex flex-wrap items-center gap-3 text-sm text-red-500"
			 role="alert"
		>
			The variants could not be loaded.
			<Button label="Try again"
					severity="secondary"
					size="small"
					@click.prevent="loadVariants"
			/>
		</div>
		<ReferenceSkeletonLoading v-else-if="variants === null"
								  :rows="2"
		/>
		<div v-for="variant in variants ?? []"
			 :key="variant.id"
			 class="flex flex-col gap-4 rounded-xl border border-surface bg-surface-0/80 p-6 dark:bg-surface-900/60"
		>
			<div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
				<div class="flex min-w-0 flex-wrap items-center gap-3">
					<h3 class="min-w-0 break-words text-lg font-bold leading-tight text-primary">
						{{ variant.name }}
					</h3>
					<Tag :severity="variant.is_active ? 'success' : 'secondary'"
						 :value="variant.is_active ? 'Active' : 'Inactive'"
					/>
				</div>
				<div class="flex flex-wrap items-center gap-x-4 gap-y-2">
					<span class="shrink-0 text-lg font-semibold">
						{{ variant.active_price === null ? '—' : toCurrencyFromCents(variant.active_price) }}
					</span>
					<Button label="Add price"
							severity="secondary"
							size="small"
							:disabled="deletingIds.has(variant.id)"
							@click.prevent="emit('add-price', variant)"
					/>
					<RowActions :actions="variantActions(variant)"
								:disabled="deletingIds.has(variant.id)"
					/>
				</div>
				<p v-if="variant.description"
				   class="w-full whitespace-pre-line break-words text-sm text-muted-color"
				>
					{{ variant.description }}
				</p>
			</div>
			<div class="border-t border-surface pt-4">
				<button :aria-controls="`price-history-${variant.id}`"
						:aria-expanded="openHistoryId === variant.id"
						class="flex cursor-pointer items-center gap-2 text-sm font-medium text-muted-color hover:text-color"
						type="button"
						@click="toggleHistory(variant)"
				>
					<font-awesome-icon :class="{ 'rotate-90': openHistoryId === variant.id }"
									   icon="fa-chevron-right"
									   class="size-3 transition-transform duration-300"
					/>
					Price history ({{ variant.prices?.length ?? 0 }})
				</button>
				<!-- Collapsed rather than removed: a delete under way must still announce that it finished. -->
				<div :id="`price-history-${variant.id}`"
					 :class="openHistoryId === variant.id ? 'grid-rows-[1fr]' : 'grid-rows-[0fr]'"
					 class="grid transition-[grid-template-rows] duration-300 ease-out"
				>
					<div class="overflow-hidden">
						<PriceList :prices="variant.prices ?? []"
								   :variant-name="variant.name"
								   :class="openHistoryId === variant.id ? 'opacity-100' : 'opacity-0'"
								   :inert="openHistoryId !== variant.id"
								   class="pt-3 transition-opacity duration-200"
								   :disabled="deletingIds.has(variant.id)"
								   @edit="price => emit('edit-price', variant, price)"
								   @deleted="loadVariants"
						/>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>
