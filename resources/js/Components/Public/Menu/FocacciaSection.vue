<script setup lang="ts">
import type {
	MenuProduct, MenuSection, MenuVariant
} from '@/types/menu'
import {
	computed, ref
} from 'vue'
import FocacciaFlavour from '@/Components/Public/Menu/FocacciaFlavour.vue'
import FocacciaSizePicker from '@/Components/Public/Menu/FocacciaSizePicker.vue'
import { toCurrencyFromCents } from '@/Helpers/Helpers'

/**
 * Pick a size, then a flavour. Most flavours share one price per size, so it shows once in the picker
 * and only a flavour that differs shows its own. With no sizes, every flavour shows its own prices.
 */
const props = defineProps<{ section: MenuSection }>()

const PICTURED = 5

const sizes = computed(() => props.section.sizes ?? [])
const selected = ref(sizes.value[0]?.name ?? '')
const size = computed(() => sizes.value.find(item => item.name === selected.value) ?? sizes.value[0])

const introduction = computed(() => [
	props.section.categories[0]?.description,
	size.value && 'Pick a size, then any flavour.',
].filter(Boolean).join(' '))

/**
 * The prices to show beside a flavour: none when it costs the chosen size's usual price and comes in
 * nothing beyond the picker's sizes.
 */
function ownPrices(product: MenuProduct): Pick<MenuVariant, 'name' | 'price'>[] {
	const variant = product.variants.find(item => item.name === size.value?.name)

	if (!variant) {
		return product.variants.map(({
			name, price 
		}) => ({
			name: name === 'Default' ? '' : name,
			price,
		}))
	}

	// What only some flavours come in, such as a box of 6
	const extras = product.variants.filter(item => item.name !== 'Default'
		&& !sizes.value.some(option => option.name === item.name))

	if (extras.length) {
		return [
			variant, ...extras
		]
	}

	return variant.price === size.value?.price
		? []
		: [
			{
				name: '',
				price: variant.price,
			},
		]
}

const flavours = computed(() => props.section.categories
	.flatMap(category => category.products)
	.map(product => ({
		product,
		prices: ownPrices(product),
	})))
const pictured = computed(() => flavours.value.filter(({ product }) => product.image_url).slice(0, PICTURED))
const listed = computed(() => flavours.value.filter(flavour => !pictured.value.includes(flavour)))
const someDiffer = computed(() => flavours.value.some(({ prices }) => prices.length))
</script>

<template>
	<section class="mx-auto max-w-7xl px-5 pt-14 pb-20 sm:px-8">
		<div class="grid items-end gap-10 lg:grid-cols-[1fr_1.35fr]">
			<div>
				<h2 class="font-display text-6xl font-medium sm:text-7xl">
					{{ section.name }}
				</h2>
				<p v-if="introduction"
				   class="mt-5 max-w-[42ch] text-lg text-muted-color"
				>
					{{ introduction }}
				</p>
			</div>
			<FocacciaSizePicker v-if="size"
								v-model="selected"
								:sizes="sizes"
			/>
		</div>

		<div v-if="pictured.length"
			 class="mt-14 grid grid-cols-2 gap-x-3 gap-y-6 sm:gap-x-4 lg:grid-cols-5"
		>
			<div v-for="({ product, prices }, index) in pictured"
				 :key="product.id"
				 :class="{ 'col-span-2 lg:col-span-1': index === 0 && pictured.length % 2 === 1 }"
			>
				<img :src="product.image_url ?? ''"
					 :alt="product.name"
					 class="h-64 w-full rounded-lg object-cover lg:h-80"
				>
				<FocacciaFlavour :product="product"
								 :prices="prices"
								 class="mt-3"
				/>
			</div>
		</div>

		<p v-if="size"
		   class="mt-14 border-b-2 border-current pb-3 text-lg"
		   aria-live="polite"
		>
			Every flavour, <strong class="font-semibold">{{ size.name }}</strong>: {{ toCurrencyFromCents(size.price) }}<template v-if="someDiffer">
				unless marked
			</template>
		</p>
		<ul v-if="listed.length"
			class="gap-x-12 sm:columns-2 lg:columns-3"
			:class="{ 'mt-14': !size }"
		>
			<li v-for="{ product, prices } in listed"
				:key="product.id"
				class="break-inside-avoid border-b border-surface py-3.5"
			>
				<FocacciaFlavour :product="product"
								 :prices="prices"
				/>
			</li>
		</ul>
	</section>
</template>
