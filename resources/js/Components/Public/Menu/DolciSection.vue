<script setup lang="ts">
import MenuPriceList from '@/Components/Public/Menu/MenuPriceList.vue'
import type { MenuSection } from '@/types/menu'
import { computed } from 'vue'

/** Categories under one heading, each with up to two photos beside its full price list. */
const props = defineProps<{ section: MenuSection }>()

const PICTURED = 2

const groups = computed(() => props.section.categories.map(category => ({
	category,
	pictured: category.products.filter(product => product.image_url).slice(0, PICTURED),
})))
</script>

<template>
	<section class="mx-auto max-w-7xl px-5 py-20 sm:px-8">
		<h2 class="font-display text-6xl font-medium sm:text-7xl">
			{{ section.name }}
		</h2>
		<div v-for="{ category, pictured } in groups"
			 :key="category.id"
			 class="mt-12"
		>
			<h3 v-if="category.name !== section.name"
				class="font-display text-3xl font-medium"
			>
				{{ category.name }}
			</h3>
			<p v-if="category.description"
			   class="mt-1 max-w-[60ch] text-lg text-muted-color"
			>
				{{ category.description }}
			</p>
			<div class="mt-6 grid gap-8 lg:gap-14"
				 :class="{ 'lg:grid-cols-2': pictured.length }"
			>
				<div v-if="pictured.length"
					 class="grid gap-3 sm:gap-4"
					 :class="{ 'grid-cols-2': pictured.length > 1 }"
				>
					<div v-for="product in pictured"
						 :key="product.id"
						 class="relative h-64 sm:h-96 lg:h-full lg:min-h-96"
					>
						<img :src="product.image_url ?? ''"
							 :alt="product.name"
							 loading="lazy"
							 class="absolute inset-0 size-full rounded-lg object-cover"
						>
					</div>
				</div>
				<MenuPriceList :products="category.products"
							   :heading="category.name === section.name ? 'h3' : 'h4'"
							   class="self-start"
				/>
			</div>
		</div>
	</section>
</template>
