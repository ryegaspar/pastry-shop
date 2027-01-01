<script setup lang="ts">
/*
 * The centred card every sign-in, registration and password page renders in. Used by both areas,
 * so it carries no area's branding: pass the logo or app name through the `logo` slot.
 */
defineProps<{
	/** Centres the card in the whole window, for pages shown without a layout. */
	fullScreen?: boolean
}>()
</script>

<template>
	<div class="flex flex-col items-center justify-center px-4 py-12"
		 :class="{ 'min-h-screen': fullScreen }"
	>
		<div v-if="$slots.logo"
			 class="mb-6"
		>
			<slot name="logo" />
		</div>
		<div class="w-full max-w-md rounded-2xl bg-(--p-content-background) p-8 shadow-sm">
			<h1 v-if="$slots.title"
				class="mb-6 text-2xl font-semibold"
			>
				<slot name="title" />
			</h1>
			<div v-if="$slots.message"
				 class="mb-4 rounded-lg bg-emphasis p-3 text-sm"
				 role="status"
			>
				<slot name="message" />
			</div>
			<slot />
		</div>
	</div>
</template>
