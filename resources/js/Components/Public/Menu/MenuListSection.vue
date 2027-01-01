<script setup lang="ts">
import MenuPriceList from '@/Components/Public/Menu/MenuPriceList.vue'
import type { MenuSection } from '@/types/menu'

/** The plain layout: a heading, then each category's introduction and price list. */
defineProps<{ section: MenuSection }>()
</script>

<template>
	<section class="mx-auto max-w-7xl px-5 py-14 sm:px-8">
		<h2 class="font-display text-5xl font-medium sm:text-6xl">
			{{ section.name }}
		</h2>
		<div v-for="category in section.categories"
			 :key="category.id"
			 class="mt-8"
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
			<MenuPriceList :products="category.products"
						   class="mt-6"
			/>
		</div>
	</section>
</template>
