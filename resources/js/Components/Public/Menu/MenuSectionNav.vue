<script setup lang="ts">
import type { MenuSection } from '@/types/menu'

/** Links to each menu section, in a bar that stays at the top while the page scrolls. */
defineProps<{ sections: MenuSection[] }>()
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
			>
				{{ section.name }}
			</a>
		</div>
	</nav>
</template>
