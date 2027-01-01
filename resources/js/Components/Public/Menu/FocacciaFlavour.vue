<script setup lang="ts">
import type {
	MenuProduct, MenuVariant
} from '@/types/menu'
import { toCurrencyFromCents } from '@/Helpers/Helpers'

/** A flavour's name and ingredients, with the prices it needs to show for itself beside the name. */
defineProps<{
	product: MenuProduct
	prices: Pick<MenuVariant, 'name' | 'price'>[]
}>()
</script>

<template>
	<div>
		<div class="flex flex-wrap items-baseline justify-between gap-x-4">
			<h3 class="font-semibold">
				{{ product.short_name }}
			</h3>
			<ul v-if="prices.length"
				class="flex flex-wrap gap-x-4"
			>
				<li v-for="(price, index) in prices"
					:key="index"
					class="font-semibold"
				>
					<span v-if="price.name"
						  class="font-normal"
					>{{ price.name }}&nbsp;</span>{{ toCurrencyFromCents(price.price) }}
				</li>
			</ul>
		</div>
		<p v-if="product.description"
		   class="text-sm text-muted-color"
		>
			{{ product.description }}
		</p>
	</div>
</template>
