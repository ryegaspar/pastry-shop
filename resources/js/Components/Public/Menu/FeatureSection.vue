<script setup lang="ts">
import type { MenuSection } from '@/types/menu'
import { computed } from 'vue'
import { toCurrencyFromCents } from '@/Helpers/Helpers'

/** Each product as a large feature: a photo to the screen's edge beside its details and prices. */
const props = defineProps<{ section: MenuSection }>()

const introduction = computed(() => props.section.categories[0]?.description)
const products = computed(() => props.section.categories.flatMap(category => category.products))
</script>

<template>
	<section class="bg-surface-50 dark:bg-surface-800"
			 :aria-label="section.name"
	>
		<p v-if="introduction"
		   class="mx-auto max-w-7xl px-5 py-10 text-lg text-muted-color sm:px-8"
		>
			{{ introduction }}
		</p>
		<div v-for="product in products"
			 :key="product.id"
			 :class="{ 'grid lg:grid-cols-2': product.image_url }"
		>
			<div v-if="product.image_url"
				 class="relative h-80 lg:h-auto lg:min-h-130"
			>
				<img :src="product.image_url"
					 :alt="product.name"
					 loading="lazy"
					 class="absolute inset-0 size-full object-cover"
				>
			</div>
			<div class="px-5 py-14 sm:px-8"
				 :class="product.image_url ? 'self-center lg:max-w-3xl lg:px-16' : 'mx-auto max-w-7xl'"
			>
				<h2 class="font-display text-5xl font-medium sm:text-6xl">
					{{ product.short_name }}
				</h2>
				<p v-if="product.description"
				   class="mt-5 max-w-[46ch] text-lg text-muted-color"
				>
					{{ product.description }}
				</p>
				<ul class="mt-8 border-t border-surface">
					<li v-for="(variant, index) in product.variants"
						:key="index"
						class="flex items-baseline justify-between gap-6 border-b border-surface py-4"
					>
						<span>
							<strong v-if="variant.name !== 'Default'"
									class="mr-2 font-semibold"
							>
								{{ variant.name }}
							</strong>
							<span v-if="variant.description"
								  class="text-muted-color"
							>
								{{ variant.description }}
							</span>
						</span>
						<span class="text-2xl font-semibold">{{ toCurrencyFromCents(variant.price) }}</span>
					</li>
				</ul>
			</div>
		</div>
	</section>
</template>
