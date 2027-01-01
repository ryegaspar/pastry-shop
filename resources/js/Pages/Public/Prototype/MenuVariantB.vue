<script setup lang="ts">
/* PROTOTYPE B: one shop-style grid, the same photo card for every product, with category filters. */
import {
	computed, ref
} from 'vue'
import type { MenuCategory } from './prototype'
import PrototypeLogo from './PrototypeLogo.vue'
import { toCurrencyFromCents } from '@/Helpers/Helpers'

const props = defineProps<{ categories: MenuCategory[] }>()

const order = [
	'focaccia', 'antipasto', 'bomboloni', 'italian-muffins'
]
const filled = computed(() => order
	.map(slug => props.categories.find(category => category.slug === slug))
	.filter(category => category !== undefined))
const active = ref<string | null>(null)
const search = ref('')

const products = computed(() => filled.value
	.filter(category => active.value === null || category.slug === active.value)
	.flatMap(category => category.products.map(product => ({
		...product,
		category: category.name
	})))
	.filter(product => `${product.name} ${product.description ?? ''}`.toLowerCase().includes(search.value.trim().toLowerCase())))
</script>

<!-- eslint-disable better-tailwindcss/no-unknown-classes -- the prototype styles `display` and `proto` itself -->
<template>
	<div class="mx-auto max-w-7xl px-5 py-10 sm:px-8">
		<h1 class="display text-5xl">
			Menu
		</h1>
		<div class="sticky top-0 z-20 -mx-5 mt-6 flex flex-wrap items-center gap-2 bg-(--page) px-5 py-3 sm:-mx-8 sm:px-8">
			<button v-for="option in [{ slug: null, name: 'Everything' }, ...filled]"
					:key="option.name"
					type="button"
					class="cursor-pointer rounded-full border px-4 py-2 font-medium"
					:class="active === option.slug ? 'border-(--ink) bg-(--ink) text-(--page)' : 'border-(--line) hover:border-(--ink)'"
					:aria-pressed="active === option.slug"
					@click="active = option.slug"
			>
				{{ option.name }}
			</button>
			<input v-model="search"
				   type="search"
				   placeholder="Search, e.g. olives"
				   aria-label="Search the menu"
				   class="w-full rounded-full border border-(--line) bg-transparent px-4 py-2 placeholder:text-(--soft) sm:ml-auto sm:w-64"
			>
		</div>
		<ul class="mt-6 grid grid-cols-2 gap-3 sm:gap-5 md:grid-cols-3 lg:grid-cols-4">
			<li v-for="product in products"
				:key="product.id"
				class="flex flex-col overflow-hidden rounded-xl bg-(--raised)"
			>
				<img v-if="product.image"
					 :src="product.image"
					 :alt="product.name"
					 loading="lazy"
					 class="aspect-4/3 w-full object-cover"
				>
				<div v-else
					 class="grid aspect-4/3 place-items-center bg-(--line) text-(--soft)"
				>
					<PrototypeLogo class="h-14"
								   gap="var(--line)"
					/>
				</div>
				<div class="flex flex-1 flex-col p-4">
					<h2 class="leading-snug font-semibold">
						{{ product.name }}
					</h2>
					<p class="mt-1 line-clamp-2 text-sm text-(--soft)">
						{{ product.description }}
					</p>
					<p class="mt-auto pt-4 text-lg font-semibold">
						<span v-if="product.variants.length > 1"
							  class="text-sm font-normal text-(--soft)"
						>From </span>{{ toCurrencyFromCents(product.variants[0].price) }}
					</p>
				</div>
			</li>
		</ul>
		<p v-if="products.length === 0"
		   class="py-20 text-center text-(--soft)"
		>
			Nothing matches that. Try another word.
		</p>
	</div>
</template>
