<script setup lang="ts">
/* PROTOTYPE A: pick a focaccia size first, then a flavour; antipasto as a feature; dolci by eye. */
import type {
	MenuCategory, MenuProduct
} from './prototype'
import {
	computed, ref
} from 'vue'
import {
	flavour, productsOf, shop
} from './prototype'
import { toCurrencyFromCents } from '@/Helpers/Helpers'

const props = defineProps<{ categories: MenuCategory[] }>()

const focaccia = computed(() => productsOf(props.categories, 'focaccia'))
const board = computed(() => productsOf(props.categories, 'antipasto')[0])

/* The Margherita stock photo is a round pizza, so it is listed without it. */
const hasPhoto = (product: MenuProduct) => product.image !== null && !product.name.startsWith('Margherita')
const pictured = computed(() => focaccia.value.filter(hasPhoto))
const listed = computed(() => focaccia.value.filter(product => !hasPhoto(product)))

const dolci = computed(() => [
	{
		name: 'Bomboloni',
		intro: 'Soft Italian doughnuts, dusted with sugar and filled to order.',
		products: productsOf(props.categories, 'bomboloni'),
	},
	{
		name: 'Italian muffins',
		intro: 'Light and fluffy like panettone, with a hint of citrus.',
		products: productsOf(props.categories, 'italian-muffins'),
	},
])

/* How each sheet is cut into small squares: columns by rows. */
const cuts: Record<string, [number, number]> = {
	'Regular': [
		3, 2 
	],
	'Large': [
		4, 3 
	],
	'Full sheet': [
		6, 4 
	],
}

const sizes = computed(() => focaccia.value[0]?.variants ?? [])
const selected = ref('Regular')
const size = computed(() => sizes.value.find(item => item.name === selected.value) ?? sizes.value[0])
</script>

<!-- eslint-disable better-tailwindcss/no-unknown-classes -- the prototype styles `display` and `proto` itself -->
<template>
	<div>
		<nav class="sticky top-0 z-20 border-b border-(--line) bg-(--page)"
			 aria-label="Menu sections"
		>
			<div class="mx-auto flex max-w-7xl gap-7 px-5 sm:px-8">
				<a v-for="section in ['Focaccia', 'Antipasto', 'Dolci']"
				   :key="section"
				   :href="`#${section.toLowerCase()}`"
				   class="py-4 font-semibold hover:text-(--gold)"
				>{{ section }}</a>
			</div>
		</nav>

		<section id="focaccia"
				 class="mx-auto max-w-7xl scroll-mt-14 px-5 pt-14 pb-20 sm:px-8"
		>
			<div class="grid items-end gap-10 lg:grid-cols-[1fr_1.35fr]">
				<div>
					<h1 class="display text-6xl sm:text-7xl">
						Focaccia
					</h1>
					<p class="mt-5 max-w-[42ch] text-lg text-(--soft)">
						Roman-style: thin and golden, crisp outside and airy inside, baked with plenty of extra-virgin olive oil. Pick a size, then any flavour.
					</p>
				</div>
				<div class="grid grid-cols-3 gap-2 sm:gap-4"
					 role="radiogroup"
					 aria-label="Focaccia size"
				>
					<button v-for="item in sizes"
							:key="item.name"
							type="button"
							role="radio"
							:aria-checked="item.name === size.name"
							class="flex cursor-pointer flex-col rounded-lg border-2 p-3 text-left transition-colors sm:p-5"
							:class="item.name === size.name ? 'border-(--gold) bg-(--raised)' : 'border-(--line) hover:border-(--soft)'"
							@click="selected = item.name"
					>
						<span class="flex h-20 items-end sm:h-28">
							<span class="grid gap-0.5"
								  :style="{ gridTemplateColumns: `repeat(${cuts[item.name]?.[0] ?? 1}, 1fr)`, width: `${(cuts[item.name]?.[0] ?? 1) / 6 * 100}%`, minWidth: `${(cuts[item.name]?.[0] ?? 1) * 0.8}rem` }"
							>
								<span v-for="square in (cuts[item.name]?.[0] ?? 1) * (cuts[item.name]?.[1] ?? 1)"
									  :key="square"
									  class="aspect-square rounded-[2px] transition-colors"
									  :class="item.name === size.name ? 'bg-(--gold)' : 'bg-(--line)'"
								/>
							</span>
						</span>
						<span class="mt-4 font-semibold">{{ item.name }}</span>
						<span class="text-sm text-(--soft)">{{ item.description }}</span>
						<span class="mt-1 text-xl font-semibold sm:text-2xl">{{ toCurrencyFromCents(item.price) }}</span>
					</button>
				</div>
			</div>

			<div class="mt-14 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-5">
				<figure v-for="(product, index) in pictured"
						:key="product.id"
						:class="{ 'col-span-2 lg:col-span-1': index === 0 }"
				>
					<img :src="product.image ?? ''"
						 :alt="product.name"
						 class="h-64 w-full rounded-lg object-cover lg:h-80"
					>
					<figcaption class="mt-3">
						<span class="font-semibold">{{ flavour(product.name) }}</span>
						<span class="block text-sm text-(--soft)">{{ product.description }}</span>
					</figcaption>
				</figure>
			</div>

			<p class="mt-14 border-b-2 border-(--ink) pb-3 text-lg"
			   aria-live="polite"
			>
				Every flavour, <strong class="font-semibold">{{ size.name }}</strong>: {{ toCurrencyFromCents(size.price) }}
			</p>
			<ul class="gap-x-12 sm:columns-2 lg:columns-3">
				<li v-for="product in listed"
					:key="product.id"
					class="break-inside-avoid border-b border-(--line) py-3.5"
				>
					<span class="font-semibold">{{ flavour(product.name) }}</span>
					<span v-if="product.description"
						  class="block text-sm text-(--soft)"
					>{{ product.description }}</span>
				</li>
			</ul>
		</section>

		<section v-if="board"
				 id="antipasto"
				 class="scroll-mt-14 bg-(--raised)"
		>
			<div class="grid lg:grid-cols-2">
				<img :src="board.image ?? ''"
					 :alt="board.name"
					 class="h-80 w-full object-cover lg:h-full lg:min-h-130"
				>
				<div class="self-center px-5 py-14 sm:px-8 lg:px-16">
					<h2 class="display text-5xl sm:text-6xl">
						Antipasto board
					</h2>
					<p class="mt-5 max-w-[46ch] text-lg text-(--soft)">
						{{ board.description }}.
					</p>
					<dl class="mt-8 border-t border-(--line)">
						<div v-for="item in board.variants"
							 :key="item.name"
							 class="flex items-baseline justify-between border-b border-(--line) py-4"
						>
							<dt><strong class="font-semibold">{{ item.name }}</strong> <span class="text-(--soft)">{{ item.description }}</span></dt>
							<dd class="text-2xl font-semibold">
								{{ toCurrencyFromCents(item.price) }}
							</dd>
						</div>
					</dl>
				</div>
			</div>
		</section>

		<section id="dolci"
				 class="mx-auto max-w-7xl scroll-mt-14 px-5 py-20 sm:px-8"
		>
			<h2 class="display text-6xl sm:text-7xl">
				Dolci
			</h2>
			<div v-for="group in dolci"
				 :key="group.name"
				 class="mt-12"
			>
				<h3 class="display text-3xl">
					{{ group.name }}
				</h3>
				<p class="mt-1 text-(--soft)">
					{{ group.intro }}
				</p>
				<div class="mt-6 grid gap-8 lg:grid-cols-2 lg:gap-14">
					<div class="grid grid-cols-2 gap-3 sm:gap-4">
						<img v-for="product in group.products.filter(hasPhoto)"
							 :key="product.id"
							 :src="product.image ?? ''"
							 :alt="product.name"
							 class="h-64 w-full rounded-lg object-cover sm:h-96 lg:h-full lg:min-h-96"
						>
					</div>
					<ul class="border-t border-(--line)">
						<li v-for="product in group.products"
							:key="product.id"
							class="flex items-baseline justify-between gap-6 border-b border-(--line) py-3.5"
						>
							<span>
								<span class="font-semibold">{{ flavour(product.name) }}</span>
								<span v-if="product.description"
									  class="block text-sm text-(--soft)"
								>{{ product.description }}</span>
							</span>
							<span class="text-lg font-semibold">{{ toCurrencyFromCents(product.variants[0].price) }}</span>
						</li>
					</ul>
				</div>
			</div>
		</section>

		<section class="bg-(--gold-solid) text-[#12100d]">
			<div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-8 gap-y-5 px-5 py-10 sm:px-8">
				<p class="display mr-auto text-3xl sm:text-4xl">
					Know what you want?
				</p>
				<a :href="`sms:${shop.text}`"
				   class="rounded-lg bg-[#12100d] px-6 py-3.5 font-semibold text-[#f8f6f1]"
				>Text to pre-order</a>
				<a :href="`tel:${shop.call}`"
				   class="font-semibold underline underline-offset-4"
				>Call {{ shop.call }}</a>
			</div>
		</section>
	</div>
</template>
