<script setup lang="ts">
import {
	Link, router, usePage
} from '@inertiajs/vue3'
import {
	contact, home, logout, menu
} from '@/routes/public'
import ColorModeMenu from '@/Components/Public/ColorModeMenu.vue'
import Logo from '@/Components/Public/Logo.vue'
import Toast from 'primevue/toast'
import { computed } from 'vue'

/*
 * The public area's layout: black header and footer in both colour modes, with the page between
 * them at full width. Each page sets its own width and padding. Keep it free of browser-only code
 * (window, document) at setup time, because it is server-rendered.
 */
const page = usePage()
const customer = computed(() => page.props.auth.customer ?? null)
const shop = computed(() => page.props.shop)
</script>

<template>
	<div class="flex min-h-screen flex-col">
		<Toast />
		<p v-if="shop.is_demo"
		   class="bg-shop-gold px-4 py-1.5 text-center text-sm font-medium text-shop-black"
		>
			Design demo. This is not the official {{ shop.name }} site.
		</p>

		<header class="on-black bg-shop-black text-surface-0">
			<nav class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-3 gap-y-2 px-5 py-4 sm:gap-x-6 sm:px-8">
				<Link :href="home.url()"
					  class="flex items-center gap-2 sm:gap-3"
				>
					<Logo class="h-6 text-shop-gold sm:h-8" />
					<span class="font-display text-base font-medium whitespace-nowrap sm:text-xl">{{ shop.name }}</span>
				</Link>
				<div class="ml-auto flex min-w-0 items-center gap-3 sm:gap-4">
					<Link :href="menu.url()"
						  class="hover:text-shop-gold"
					>
						Menu
					</Link>
					<Link :href="contact.url()"
						  class="hover:text-shop-gold"
					>
						Contact
					</Link>
					<template v-if="customer">
						<span class="max-w-40 truncate text-surface-300">{{ customer.name }}</span>
						<button type="button"
								class="cursor-pointer whitespace-nowrap hover:text-shop-gold"
								@click="router.post(logout.url())"
						>
							Sign out
						</button>
					</template>
					<ColorModeMenu />
				</div>
			</nav>
		</header>

		<main class="flex-1">
			<slot />
		</main>

		<footer class="bg-shop-black text-surface-300">
			<div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-8 md:grid-cols-3">
				<div>
					<Logo class="h-12 text-shop-gold" />
					<p class="mt-3 font-display text-2xl font-medium text-surface-0">
						{{ shop.name }}
					</p>
				</div>
				<dl class="space-y-1.5">
					<div v-for="row in shop.hours"
						 :key="row.days"
						 class="flex justify-between gap-6"
					>
						<dt>{{ row.days }}</dt>
						<dd class="text-surface-0">
							{{ row.open }}
						</dd>
					</div>
				</dl>
				<div class="space-y-1.5 md:text-right">
					<p>{{ shop.address }}</p>
					<p>Call {{ shop.phone }}</p>
					<p>Text {{ shop.text_phone }} to pre-order</p>
				</div>
			</div>
		</footer>
	</div>
</template>
