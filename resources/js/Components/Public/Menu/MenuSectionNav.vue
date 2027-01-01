<script setup lang="ts">
import type { MenuSection } from '@/types/menu'
import { router } from '@inertiajs/vue3'
import { usePreferredReducedMotion } from '@vueuse/core'

/** Links to each menu section, in a bar that stays at the top while the page scrolls. */
defineProps<{ sections: MenuSection[] }>()

const reducedMotion = usePreferredReducedMotion()

/** Glides to the section, or jumps straight there for visitors who prefer reduced motion. */
const scrollToSection = (key: string) => {
	const section = document.getElementById(key)

	section?.scrollIntoView({ behavior: reducedMotion.value === 'reduce' ? 'auto' : 'smooth' })
	// Moves keyboard focus along, so Tab continues from the section
	section?.focus({ preventScroll: true })

	// Updates the address through Inertia, which would otherwise cut the animation short
	router.replace({
		url: `${window.location.pathname}${window.location.search}#${key}`,
		preserveScroll: true,
		preserveState: true,
	})
}
</script>

<template>
	<nav class="sticky top-0 z-20 border-b border-surface bg-surface-0 dark:bg-surface-900"
		 aria-label="Menu sections"
	>
		<div class="mx-auto flex max-w-7xl gap-7 overflow-x-auto px-5 sm:px-8">
			<a v-for="section in sections"
			   :key="section.key"
			   :href="`#${section.key}`"
			   class="py-4 font-semibold whitespace-nowrap hover:text-primary"
			   @click.exact.prevent="scrollToSection(section.key)"
			>
				{{ section.name }}
			</a>
		</div>
	</nav>
</template>
