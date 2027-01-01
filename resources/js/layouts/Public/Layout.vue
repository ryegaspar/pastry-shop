<script setup lang="ts">
import {
	Link, router, usePage
} from '@inertiajs/vue3'
import {
	home, login, logout, register
} from '@/routes/public'
import ColorModeMenu from '@/Components/Public/ColorModeMenu.vue'
import Toast from 'primevue/toast'
import { computed } from 'vue'

/*
 * The public area's layout: a placeholder header and a content slot. Each project designs its
 * public site, so replace this freely; keep it free of browser-only code (window, document) at
 * setup time, because it is server-rendered.
 */
const page = usePage()
const customer = computed(() => page.props.auth.customer ?? null)
const appName = import.meta.env.VITE_APP_NAME || 'Laravel'
</script>

<template>
	<div class="flex min-h-screen flex-col">
		<Toast />
		<header class="border-b border-surface">
			<nav class="mx-auto flex max-w-6xl items-center gap-4 px-4 py-3">
				<Link :href="home.url()"
					  class="text-lg font-semibold"
				>
					{{ appName }}
				</Link>
				<div class="ml-auto flex items-center gap-4 text-sm">
					<template v-if="customer">
						<span class="text-muted-color">{{ customer.name }}</span>
						<button type="button"
								class="cursor-pointer hover:underline"
								@click="router.post(logout.url())"
						>
							Sign out
						</button>
					</template>
					<template v-else>
						<Link :href="login.url()">
							Sign in
						</Link>
						<Link :href="register.url()">
							Register
						</Link>
					</template>
					<ColorModeMenu />
				</div>
			</nav>
		</header>
		<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
			<slot />
		</main>
	</div>
</template>
