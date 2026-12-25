<script setup lang="ts">
/*
 * One variant's price history. The prices are shown in the order given, which is newest first as the
 * server sends them.
 */
import {
	toCurrencyFromCents, toShortDate
} from '@/Helpers/Helpers'
import type { Price } from '@/types/catalog'
import Tag from 'primevue/tag'

defineProps<{ prices: readonly Price[] }>()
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
		</li>
	</ul>
</template>
