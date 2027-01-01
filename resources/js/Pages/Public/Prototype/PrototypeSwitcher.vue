<script setup lang="ts">
/* PROTOTYPE: floating bar that flips between designs. Arrow keys work too. */
import {
	Link, router, usePage
} from '@inertiajs/vue3'
import {
	computed, onMounted, onUnmounted
} from 'vue'
import {
	home, menu
} from '@/routes/public/prototype'

const props = defineProps<{
	page: 'home' | 'menu'
	variants: Record<string, string>
	current: string
}>()

const keys = computed(() => Object.keys(props.variants))

const inertiaPage = usePage()

function step(by: number): void {
	const next = keys.value[(keys.value.indexOf(props.current) + by + keys.value.length) % keys.value.length]

	router.visit(`${inertiaPage.url.split(/[?#]/)[0]}?variant=${next}`, { replace: true })
}

function onKey(event: KeyboardEvent): void {
	if ((event.target as HTMLElement).closest('input, textarea, [contenteditable], [role=radiogroup]')) {
		return
	}

	if (event.key === 'ArrowLeft') {
		step(-1)
	}

	if (event.key === 'ArrowRight') {
		step(1)
	}
}

onMounted(() => window.addEventListener('keydown', onKey))
onUnmounted(() => window.removeEventListener('keydown', onKey))
</script>

<template>
	<div class="fixed bottom-4 left-1/2 z-50 flex -translate-x-1/2 items-center gap-1 rounded-full bg-[#2447d8] p-1.5 text-sm whitespace-nowrap text-white shadow-xl">
		<button type="button"
				class="size-9 cursor-pointer rounded-full hover:bg-white/20"
				aria-label="Previous design"
				@click="step(-1)"
		>
			←
		</button>
		<span class="px-1 font-semibold">{{ current }} ({{ variants[current] }})</span>
		<button type="button"
				class="size-9 cursor-pointer rounded-full hover:bg-white/20"
				aria-label="Next design"
				@click="step(1)"
		>
			→
		</button>
		<Link :href="props.page === 'home' ? menu.url() : home.url()"
			  class="rounded-full bg-white/20 px-3 py-2 hover:bg-white/30"
		>
			{{ props.page === 'home' ? 'See menus' : 'See homes' }}
		</Link>
	</div>
</template>
