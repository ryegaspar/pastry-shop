<script setup lang="ts">
/* PROTOTYPE: placeholder croissant mark. Drawn in currentColor; `gap` is the colour behind it. */
withDefaults(defineProps<{ gap?: string }>(), { gap: '#12100d' })
</script>

<template>
	<svg viewBox="0 0 64 46"
		 aria-hidden="true"
	>
		<path d="M3 39C1 25 8 15 17 12C20 5 27 3 32 3C37 3 44 5 47 12C56 15 63 25 61 39C60.500 43 56 43.500 54 40C50 33 44 30 40 30C37 32 27 32 24 30C20 30 14 33 10 40C8 43.500 3.500 43 3 39Z"
			  fill="currentColor"
		/>
		<path d="M17 11C18 19 21 26 25 32M47 11C46 19 43 26 39 32M6 20C10 25 13 30 15 36M58 20C54 25 51 30 49 36"
			  fill="none"
			  :stroke="gap"
			  stroke-width="2.500"
		/>
	</svg>
</template>
