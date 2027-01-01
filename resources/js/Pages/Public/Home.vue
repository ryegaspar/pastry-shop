<script setup lang="ts">
import {
	Head, Link, usePage
} from '@inertiajs/vue3'
import { computed } from 'vue'
import { menu } from '@/routes/public'

const page = usePage()
const shop = computed(() => page.props.shop)

/* This page's own photos, separate from the product photos edited in the admin. */
const parts = [
	{
		name: 'Focaccia',
		hash: '#focaccia',
		photo: {
			src: '/images/home/rosemary-focaccia.webp',
			width: 800,
			height: 1200,
		},
		offset: 'lg:mt-28',
	},
	{
		name: 'Antipasto',
		hash: '#antipasto',
		photo: {
			src: '/images/home/antipasto-board.webp',
			width: 1200,
			height: 800,
		},
		offset: 'lg:mt-14',
	},
	{
		name: 'Dolci',
		hash: '#dolci',
		photo: {
			src: '/images/home/plain-bomboloni.webp',
			width: 1200,
			height: 800,
		},
		offset: '',
	},
]
const crowdPhoto = '/images/home/focaccia-alla-barese.webp'
</script>

<template>
	<Head title="Home" />

	<div>
		<section class="overflow-hidden bg-shop-black text-surface-0">
			<div class="mx-auto grid max-w-7xl gap-10 px-5 pt-10 sm:px-8 lg:grid-cols-[1fr_1.25fr] lg:pt-0">
				<div class="self-center lg:py-24">
					<h1 class="font-display text-5xl leading-[1.05] font-medium text-balance sm:text-6xl xl:text-7xl">
						Roman focaccia, cut from the sheet
					</h1>
					<p class="mt-6 max-w-[38ch] text-lg text-surface-200">
						Crisp, golden and heavy on the olive oil. Plus antipasto boards, and bomboloni filled to order.
					</p>
					<div class="mt-8 flex flex-wrap items-center gap-6">
						<Link :href="menu.url()"
							  class="rounded-lg bg-shop-gold px-6 py-3.5 font-semibold text-shop-black hover:bg-shop-gold/85"
						>
							See the menu
						</Link>
						<a :href="`sms:${shop.text_phone}`"
						   class="font-semibold underline underline-offset-4 hover:text-shop-gold"
						>
							Text to pre-order
						</a>
					</div>
				</div>
				<div class="grid grid-cols-3 gap-2 sm:gap-4">
					<Link v-for="part in parts"
						  :key="part.name"
						  :href="menu.url() + part.hash"
						  class="group relative block h-72 overflow-hidden rounded-t-full sm:h-110 lg:h-auto lg:min-h-150"
						  :class="part.offset"
					>
						<img v-bind="part.photo"
							 alt=""
							 class="absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105 motion-reduce:transition-none"
						>
						<span class="absolute inset-x-0 bottom-0 bg-linear-to-t from-shop-black to-transparent px-2 pt-20 pb-5 text-center font-display text-lg font-medium sm:pb-8 sm:text-3xl">
							{{ part.name }}
						</span>
					</Link>
				</div>
			</div>
		</section>

		<section class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">
			<div>
				<h2 class="font-display text-4xl font-medium sm:text-5xl">
					Feeding a crowd?
				</h2>
				<p class="mt-5 max-w-[46ch] text-lg text-muted-color">
					A full sheet of focaccia serves 16 to 24. Add an antipasto board and lunch is done.
				</p>
				<Link :href="menu.url() + '#focaccia'"
					  class="mt-6 inline-block font-semibold text-primary underline underline-offset-4 hover:decoration-2"
				>
					Compare the sizes
				</Link>
			</div>
			<img :src="crowdPhoto"
				 alt="Focaccia alla Barese with tomatoes and rosemary"
				 width="799"
				 height="1200"
				 loading="lazy"
				 class="h-96 w-full rounded-lg object-cover lg:h-120"
			>
		</section>

		<section class="bg-surface-50 dark:bg-surface-800">
			<div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:px-8 md:grid-cols-2">
				<div>
					<h2 class="font-display text-4xl font-medium">
						Come by
					</h2>
					<p class="mt-3 text-lg text-muted-color">
						{{ shop.address }}
					</p>
				</div>
				<dl>
					<div v-for="row in shop.hours"
						 :key="row.days"
						 class="flex justify-between gap-6 border-b border-surface py-3 text-lg"
					>
						<dt>{{ row.days }}</dt>
						<dd class="font-semibold">
							{{ row.open }}
						</dd>
					</div>
				</dl>
			</div>
		</section>
	</div>
</template>
