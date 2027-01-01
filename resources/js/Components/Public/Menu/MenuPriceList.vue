<script setup lang="ts">
import type {
	MenuProduct, MenuVariant
} from '@/types/menu'
import { toCurrencyFromCents } from '@/Helpers/Helpers'

/** Products as rows of name, description and price, with a line per variant when sold in several. */
defineProps<{
	products: MenuProduct[]
	/** The product names' heading level: one below the heading above the list. */
	heading: 'h3' | 'h4'
}>()

/** Whether a price is all there is to show: one variant, with no name or description for customers. */
const hasOnlyPrice = (variants: MenuVariant[]) => variants.length === 1
	&& variants[0]?.name === 'Default' && !variants[0].description
</script>

<template>
	<ul class="border-t border-surface">
		<li v-for="product in products"
			:key="product.id"
			class="flex flex-wrap items-baseline justify-between gap-x-6 gap-y-2 border-b border-surface py-3.5"
		>
			<div class="min-w-0 flex-1 basis-48">
				<component :is="heading"
						   class="font-semibold"
				>
					{{ product.short_name }}
				</component>
				<p v-if="product.description"
				   class="text-sm text-muted-color"
				>
					{{ product.description }}
				</p>
			</div>
			<p v-if="hasOnlyPrice(product.variants)"
			   class="text-lg font-semibold"
			>
				{{ toCurrencyFromCents(product.variants[0]!.price) }}
			</p>
			<ul v-else
				class="ml-auto space-y-1"
			>
				<li v-for="(variant, index) in product.variants"
					:key="index"
					class="flex items-baseline justify-end gap-2"
				>
					<span v-if="variant.name !== 'Default'">{{ variant.name }}</span>
					<span v-if="variant.description"
						  class="text-sm text-muted-color"
					>
						{{ variant.description }}
					</span>
					<span class="text-lg font-semibold">{{ toCurrencyFromCents(variant.price) }}</span>
				</li>
			</ul>
		</li>
	</ul>
</template>
