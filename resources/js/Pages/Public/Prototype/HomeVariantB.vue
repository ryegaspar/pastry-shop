<script setup lang="ts">
/* PROTOTYPE B: one photo fills the screen, then a full-width band for each part of the menu. */
import {
	photos, shop
} from './prototype'
import { Link } from '@inertiajs/vue3'
import { menu } from '@/routes/public/prototype'

const bands = [
	{
		name: 'Focaccia',
		hash: '#focaccia',
		text: 'Thin, golden and crisp, in three sizes. From $7.00.',
		photo: photos.onion
	},
	{
		name: 'Antipasto',
		hash: '#antipasto',
		text: 'Cold cuts, cheeses, olives and marinated vegetables, with focaccia. From $39.95.',
		photo: photos.antipasto
	},
	{
		name: 'Dolci',
		hash: '#dolci',
		text: 'Bomboloni filled to order, and citrus-scented Italian muffins. From $3.00.',
		photo: photos.filled
	},
]
</script>

<!-- eslint-disable better-tailwindcss/no-unknown-classes -- the prototype styles `display` and `proto` itself -->
<template>
	<div>
		<section class="relative flex min-h-[78vh] items-end bg-[#12100d] text-[#f8f6f1]">
			<img :src="photos.bomboloni"
				 alt="A pan of sugar-dusted bomboloni"
				 class="absolute inset-0 size-full object-cover"
			>
			<div class="absolute inset-0 bg-linear-to-t from-[#12100d] via-[#12100d]/45 to-transparent" />
			<div class="relative mx-auto flex w-full max-w-7xl flex-wrap items-end justify-between gap-8 px-5 pt-60 pb-12 sm:px-8">
				<h1 class="display max-w-[13ch] text-6xl leading-none sm:text-7xl lg:text-8xl">
					A little Rome in Medfield
				</h1>
				<Link :href="menu.url()"
					  class="rounded-lg bg-[#e6bb45] px-7 py-4 text-lg font-semibold text-[#12100d] hover:bg-[#f0cd6c]"
				>
					See the menu
				</Link>
			</div>
		</section>

		<Link v-for="(band, index) in bands"
			  :key="band.name"
			  :href="menu.url() + band.hash"
			  class="group grid md:grid-cols-2"
		>
			<div class="h-72 overflow-hidden md:h-115"
				 :class="{ 'md:order-2': index % 2 === 1 }"
			>
				<img :src="band.photo"
					 alt=""
					 class="size-full object-cover transition-transform duration-500 group-hover:scale-105 motion-reduce:transition-none"
				>
			</div>
			<div class="self-center px-5 py-12 sm:px-12 lg:px-20">
				<h2 class="display text-5xl group-hover:text-(--gold) lg:text-6xl">
					{{ band.name }}
				</h2>
				<p class="mt-4 max-w-[38ch] text-lg text-(--soft)">
					{{ band.text }}
				</p>
			</div>
		</Link>

		<section class="bg-(--gold-solid) text-[#12100d]">
			<div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-10 gap-y-6 px-5 py-12 sm:px-8">
				<p class="display text-3xl">
					{{ shop.address }}
				</p>
				<a :href="`sms:${shop.text}`"
				   class="rounded-lg bg-[#12100d] px-6 py-3.5 font-semibold text-[#f8f6f1]"
				>Text to pre-order</a>
			</div>
		</section>
	</div>
</template>
