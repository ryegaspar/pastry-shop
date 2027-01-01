<script setup lang="ts">
/* PROTOTYPE C: a restaurant menu. Words and prices on one side, a tall photo that follows along. */
import {
	flavour, photos, productsOf
} from './prototype'
import type { MenuCategory } from './prototype'
import { computed } from 'vue'
import { toCurrencyFromCents } from '@/Helpers/Helpers'

const props = defineProps<{ categories: MenuCategory[] }>()

const sections = computed(() => [
	{
		slug: 'focaccia',
		name: 'Focaccia',
		photo: photos.rosemary
	},
	{
		slug: 'antipasto',
		name: 'Antipasto',
		photo: photos.antipasto
	},
	{
		slug: 'bomboloni',
		name: 'Bomboloni',
		photo: photos.bomboloni
	},
	{
		slug: 'italian-muffins',
		name: 'Italian muffins',
		photo: photos.muffins
	},
].map(section => ({
	...section,
	products: productsOf(props.categories, section.slug)
})))
</script>

<!-- eslint-disable better-tailwindcss/no-unknown-classes -- the prototype styles `display` and `proto` itself -->
<template>
	<div>
		<section v-for="(section, index) in sections"
				 :id="section.slug"
				 :key="section.slug"
				 class="grid lg:grid-cols-2"
		>
			<div :class="{ 'lg:order-2': index % 2 === 1 }">
				<img :src="section.photo"
					 alt=""
					 class="h-72 w-full object-cover lg:sticky lg:top-0 lg:h-screen"
				>
			</div>
			<div class="mx-auto w-full max-w-2xl px-5 py-14 sm:px-10 lg:min-h-screen lg:py-24">
				<h2 class="display text-6xl sm:text-7xl">
					{{ section.name }}
				</h2>

				<template v-if="section.slug === 'focaccia'">
					<ul class="mt-8 flex flex-wrap gap-x-10 gap-y-3 border-y border-(--line) py-5">
						<li v-for="size in section.products[0]?.variants"
							:key="size.name"
						>
							<span class="text-xl font-semibold text-(--gold)">{{ toCurrencyFromCents(size.price) }}</span>
							<span class="block text-sm"><strong class="font-semibold">{{ size.name }}</strong>, {{ size.description?.toLowerCase() }}</span>
						</li>
					</ul>
					<ul class="mt-8 space-y-4">
						<li v-for="product in section.products"
							:key="product.id"
						>
							<span class="display text-2xl leading-tight">{{ flavour(product.name) }}</span>
							<span class="block text-(--soft)">{{ product.description }}</span>
						</li>
					</ul>
				</template>

				<ul v-else
					class="mt-10 space-y-6"
				>
					<li v-for="product in section.products"
						:key="product.id"
					>
						<div v-for="variant in product.variants"
							 :key="variant.name"
							 class="mb-1 flex items-baseline gap-3"
						>
							<span class="display text-2xl leading-tight">{{ product.variants.length > 1 ? `${variant.name}, ${variant.description?.toLowerCase()}` : flavour(product.name) }}</span>
							<span class="min-w-6 flex-1 border-b border-dotted border-(--soft)" />
							<span class="font-semibold text-(--gold)">{{ toCurrencyFromCents(variant.price) }}</span>
						</div>
						<span class="block text-(--soft)">{{ product.description }}</span>
					</li>
				</ul>
			</div>
		</section>
	</div>
</template>
