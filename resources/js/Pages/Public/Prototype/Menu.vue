<script setup lang="ts">
/*
 * PROTOTYPE: which menu layout? Three designs on `/prototype/menu`, switched by `?variant=`.
 * Throwaway: rewrite the chosen one properly, then delete this folder and its routes.
 */
import {
	Head, usePage
} from '@inertiajs/vue3'
import type { MenuCategory } from './prototype'
import MenuVariantA from './MenuVariantA.vue'
import MenuVariantB from './MenuVariantB.vue'
import MenuVariantC from './MenuVariantC.vue'
import PrototypeLayout from './PrototypeLayout.vue'
import PrototypeSwitcher from './PrototypeSwitcher.vue'
import { computed } from 'vue'

defineOptions({ layout: PrototypeLayout })

defineProps<{ categories: MenuCategory[] }>()

const page = usePage()
const designs = {
	A: MenuVariantA,
	B: MenuVariantB,
	C: MenuVariantC
}
const current = computed(() => (page.url.match(/variant=([ABC])/)?.[1] ?? 'A') as keyof typeof designs)
</script>

<template>
	<div>
		<Head title="Menu" />
		<component :is="designs[current]"
				   :categories="categories"
		/>
		<PrototypeSwitcher page="menu"
						   :current="current"
						   :variants="{ A: 'Each section its own way', B: 'Photo cards', C: 'Text and photo' }"
		/>
	</div>
</template>
