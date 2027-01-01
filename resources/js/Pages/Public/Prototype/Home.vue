<script setup lang="ts">
/* PROTOTYPE: which Home page? Two designs on `/prototype/home`, switched by `?variant=`. */
import {
	Head, usePage
} from '@inertiajs/vue3'
import HomeVariantA from './HomeVariantA.vue'
import HomeVariantB from './HomeVariantB.vue'
import PrototypeLayout from './PrototypeLayout.vue'
import PrototypeSwitcher from './PrototypeSwitcher.vue'
import { computed } from 'vue'

defineOptions({ layout: PrototypeLayout })

const page = usePage()
const designs = {
	A: HomeVariantA,
	B: HomeVariantB
}
const current = computed(() => (page.url.match(/variant=([AB])/)?.[1] ?? 'A') as keyof typeof designs)
</script>

<template>
	<div>
		<Head title="Home" />
		<component :is="designs[current]" />
		<PrototypeSwitcher page="home"
						   :current="current"
						   :variants="{ A: 'Three photos', B: 'One big photo' }"
		/>
	</div>
</template>
