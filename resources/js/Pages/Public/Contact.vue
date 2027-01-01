<script setup lang="ts">
import {
	Head, usePage
} from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const shop = computed(() => page.props.shop)
</script>

<template>
	<Head title="Contact" />

	<section class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:py-20">
		<h1 class="font-display text-6xl font-medium sm:text-7xl">
			Contact
		</h1>
		<div class="mt-12 grid gap-12 md:grid-cols-2">
			<div>
				<h2 class="font-display text-3xl font-medium">
					Order ahead
				</h2>
				<dl class="mt-4 text-lg">
					<div class="flex flex-wrap justify-between gap-x-6 border-b border-surface py-3">
						<dt>Call</dt>
						<dd>
							<a :href="`tel:${shop.phone}`"
							   class="font-semibold text-primary underline underline-offset-4 hover:decoration-2"
							>
								{{ shop.phone }}
							</a>
						</dd>
					</div>
					<div class="flex flex-wrap justify-between gap-x-6 border-b border-surface py-3">
						<dt>Text to pre-order</dt>
						<dd>
							<a :href="`sms:${shop.text_phone}`"
							   class="font-semibold text-primary underline underline-offset-4 hover:decoration-2"
							>
								{{ shop.text_phone }}
							</a>
						</dd>
					</div>
				</dl>
			</div>
			<div>
				<h2 class="font-display text-3xl font-medium">
					Come by
				</h2>
				<p class="mt-4 border-b border-surface py-3 text-lg">
					{{ shop.address }}
				</p>
				<dl class="text-lg">
					<div v-for="row in shop.hours"
						 :key="row.days"
						 class="flex justify-between gap-6 border-b border-surface py-3"
					>
						<dt>{{ row.days }}</dt>
						<dd class="font-semibold whitespace-nowrap">
							{{ row.open }}
						</dd>
					</div>
				</dl>
			</div>
		</div>
	</section>
</template>
