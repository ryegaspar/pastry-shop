<script setup lang="ts">
/* PROTOTYPE: header, footer, colours and fonts for the throwaway designs. */
import {
	Head, Link
} from '@inertiajs/vue3'
import {
	home, menu
} from '@/routes/public/prototype'
import {
	onMounted, watch
} from 'vue'
import PrototypeLogo from './PrototypeLogo.vue'
import { shop } from './prototype'
import { useColorMode } from '@/Composables/useColorMode'

const {
	isDark, setMode
} = useColorMode()

onMounted(() => watch(isDark, dark => document.documentElement.classList.toggle('app-dark', dark), { immediate: true }))
</script>

<!-- eslint-disable better-tailwindcss/no-unknown-classes -- the prototype styles `display` and `proto` itself -->
<template>
	<div class="proto flex min-h-screen flex-col pb-16">
		<Head>
			<link head-key="proto-fonts"
				  rel="stylesheet"
				  href="https://fonts.googleapis.com/css2?family=Bodoni+Moda:opsz,wght@6..96,500;6..96,600&family=Instrument+Sans:wght@400;500;600&display=swap"
			>
		</Head>

		<p class="bg-(--gold-solid) px-4 py-1.5 text-center text-sm font-medium text-[#12100d]">
			Design demo. This is not the official Da Je Medfield site.
		</p>

		<header class="bg-[#12100d] text-[#f8f6f1]">
			<nav class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-7 gap-y-3 px-5 py-4 sm:px-8">
				<Link :href="home.url()"
					  class="flex items-center gap-3"
				>
					<PrototypeLogo class="h-8 text-[#e6bb45]" />
					<span class="display text-xl whitespace-nowrap">Da Je Medfield</span>
				</Link>
				<div class="ml-auto flex items-center gap-5 sm:gap-7">
					<Link :href="menu.url()"
						  class="hover:text-[#e6bb45]"
					>
						Menu
					</Link>
					<a href="#contact"
					   class="hover:text-[#e6bb45]"
					>
						Contact
					</a>
					<button type="button"
							class="grid size-10 cursor-pointer place-items-center rounded-full hover:text-[#e6bb45]"
							:aria-label="isDark ? 'Switch to light' : 'Switch to dark'"
							@click="setMode(isDark ? 'light' : 'dark')"
					>
						<FontAwesomeIcon :icon="isDark ? 'fa-sun' : 'fa-moon'" />
					</button>
				</div>
			</nav>
		</header>

		<main class="flex-1">
			<slot />
		</main>

		<footer id="contact"
				class="bg-[#12100d] text-[#cdc9bf]"
		>
			<div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-8 md:grid-cols-3">
				<div>
					<PrototypeLogo class="h-12 text-[#e6bb45]" />
					<p class="display mt-3 text-2xl text-[#f8f6f1]">
						Da Je Medfield
					</p>
				</div>
				<dl class="space-y-1.5">
					<div v-for="row in shop.hours"
						 :key="row.days"
						 class="flex justify-between gap-6"
					>
						<dt>{{ row.days }}</dt>
						<dd class="text-[#f8f6f1]">
							{{ row.open }}
						</dd>
					</div>
				</dl>
				<div class="space-y-1.5 md:text-right">
					<p>{{ shop.address }}</p>
					<p>Call {{ shop.call }}</p>
					<p>Text {{ shop.text }} to pre-order</p>
				</div>
			</div>
		</footer>
	</div>
</template>

<style>
.proto {
	--page: #faf6ee;
	--raised: #ede6d9;
	--line: #d3c8b3;
	--ink: #1d1915;
	--soft: #62584a;
	--gold: #7a5410;
	--gold-solid: #e6bb45;

	background: var(--page);
	color: var(--ink);
	font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
}

.app-dark .proto {
	--page: #1c1b18;
	--raised: #282622;
	--line: #45423a;
	--ink: #f8f6f1;
	--soft: #b5b0a5;
	--gold: #e6bb45;
}

.proto .display {
	font-family: 'Bodoni Moda', Didot, 'Bodoni MT', Georgia, serif;
	font-weight: 500;
	letter-spacing: -0.015em;
	text-wrap: balance;
}

.proto :focus-visible {
	outline: 2px solid var(--gold-solid);
	outline-offset: 3px;
}

@media (prefers-reduced-motion: no-preference) {
	html:has(.proto) {
		scroll-behavior: smooth;
	}
}
</style>
