<script setup lang="ts">
import { computed } from 'vue'
import { usePage } from '@inertiajs/vue3'

/** A gold band with links that open the phone's own message and call apps. */
const page = usePage()
const shop = computed(() => page.props.shop)
</script>

<template>
	<section class="bg-shop-gold text-shop-black">
		<div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-8 gap-y-5 px-5 py-10 sm:px-8">
			<h2 class="mr-auto font-display text-3xl font-medium sm:text-4xl">
				Know what you want?
			</h2>
			<a :href="`sms:${shop.text_phone}`"
			   class="rounded-lg bg-shop-black px-6 py-3.5 font-semibold text-surface-0 hover:bg-shop-black/85"
			>
				Text to pre-order
			</a>
			<a :href="`tel:${shop.phone}`"
			   class="font-semibold underline underline-offset-4 hover:decoration-2"
			>
				Call {{ shop.phone }}
			</a>
		</div>
	</section>
</template>
