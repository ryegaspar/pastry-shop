<script setup lang="ts">
import {
	Head, usePage
} from '@inertiajs/vue3'
import type { Component } from 'vue'
import DolciSection from '@/Components/Public/Menu/DolciSection.vue'
import FeatureSection from '@/Components/Public/Menu/FeatureSection.vue'
import FocacciaSection from '@/Components/Public/Menu/FocacciaSection.vue'
import MenuListSection from '@/Components/Public/Menu/MenuListSection.vue'
import type { MenuSection } from '@/types/menu'
import MenuSectionNav from '@/Components/Public/Menu/MenuSectionNav.vue'
import PreOrderBand from '@/Components/Public/PreOrderBand.vue'
import { computed } from 'vue'

defineProps<{ sections: MenuSection[] }>()

/* Layouts without a component of their own use the plain list. */
const layouts: Partial<Record<MenuSection['layout'], Component>> = {
	sizes: FocacciaSection,
	feature: FeatureSection,
	dolci: DolciSection,
}

const page = usePage()
const shop = computed(() => page.props.shop)
</script>

<template>
	<Head title="Menu" />

	<div>
		<h1 class="sr-only">
			Menu
		</h1>
		<template v-if="sections.length">
			<MenuSectionNav :sections="sections" />
			<component :is="layouts[section.layout] ?? MenuListSection"
					   v-for="section in sections"
					   :id="section.key"
					   :key="section.key"
					   :section="section"
					   tabindex="-1"
					   class="scroll-mt-14 outline-none"
			/>
			<PreOrderBand />
		</template>
		<div v-else
			 class="mx-auto max-w-7xl px-5 py-20 text-lg sm:px-8"
		>
			<p>The menu is being updated. Please call us to order.</p>
			<p class="mt-2 text-2xl font-semibold">
				<a :href="`tel:${shop.phone}`"
				   class="text-primary underline underline-offset-4 hover:decoration-2"
				>
					{{ shop.phone }}
				</a>
			</p>
		</div>
	</div>
</template>
