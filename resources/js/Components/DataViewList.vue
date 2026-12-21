<script setup lang="ts" generic="T extends Record<string, unknown>">
/*
 * The body of a card-style list page: a skeleton while `useDatatable` loads, then one rounded
 * card per row, or an empty state. The page supplies the skeleton and the card's contents; the
 * swap, the keying and the row effects live here so every list page gets them the same way.
 *
 * Rows are keyed by `dataKey`, never by index. The composable's row effects follow the row, and
 * an index key hands a flashing or removing row's DOM node to its neighbour once a delete
 * splices the array.
 *
 * The `index` handed to the `#item` slot is the row's position in `items`, which is what
 * `changeRowAt` / `flashThenRemoveRowAt` expect. That holds because DataView is not paginated
 * here — the Paginator below the list asks the server for the next page instead.
 *
 * Each card is `overflow-hidden rounded-xl` with no background of its own: the row flash paints
 * the card's background, so the page's panels must stay translucent for it to show through.
 * DataView's own content background is cleared for the same reason, and so the page background
 * shows in the gaps between cards rather than a slab of DataView's surface colour.
 */
import {
	computed, ref, watch
} from 'vue'
import DataView from 'primevue/dataview'

const props = defineProps<{
	items: readonly T[]
	loading: boolean
	/** The row identity — the same key passed to `useDatatable`. */
	dataKey: keyof T & string
	/** `useDatatable`'s `rowEffectClass`. */
	rowClass: (item: T) => string[]
	/** A FontAwesome name for the empty state. */
	emptyIcon: string
	emptyMessage: string
}>()

defineSlots<{
	skeleton(): unknown
	item(props: { item: T, index: number }): unknown
}>()

/*
 * `loading` alone is not enough to pick the skeleton: `useDatatable` sends its first request from
 * the page's `onMounted`, so the page renders once with `loading` false and no rows, and the empty
 * state flashed before the skeleton. Until one load has finished, the skeleton shows. A first
 * request that fails still finishes, so an error lands on the empty state rather than a skeleton
 * that never goes away. Rows already present (a seeded first page) count as loaded.
 */
const hasLoaded = ref(props.items.length > 0)

watch(() => props.loading, (isLoading, wasLoading) => {
	if (wasLoading && !isLoading) {
		hasLoaded.value = true
	}
})

const showSkeleton = computed(() => props.loading || !hasLoaded.value)
</script>

<template>
	<Transition name="fade"
				mode="out-in"
	>
		<div v-if="showSkeleton"
			 key="loading"
		>
			<slot name="skeleton"/>
		</div>
		<DataView v-else
				  key="data"
				  :value="[...items]"
				  :data-key="dataKey"
				  :pt="{ content: { class: 'bg-transparent' } }"
		>
			<template #empty>
				<div class="flex flex-col items-center justify-center gap-3 py-16 text-surface-500">
					<font-awesome-icon :icon="emptyIcon"
									   class="text-5xl opacity-25"
					/>
					<p class="font-semibold text-surface-400">{{ emptyMessage }}</p>
				</div>
			</template>
			<template #list>
				<div class="flex flex-col gap-4">
					<div v-for="(item, index) in items"
						 :key="String(item[dataKey])"
						 :class="['overflow-hidden rounded-xl', rowClass(item)]"
					>
						<slot name="item"
							  :item="item"
							  :index="index"
						/>
					</div>
				</div>
			</template>
		</DataView>
	</Transition>
</template>
