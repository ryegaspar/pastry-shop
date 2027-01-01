<script setup lang="ts">
/* PROTOTYPE A: a black opening with three tall photos, one per part of the menu. */
import {
	photos, shop
} from './prototype'
import { Link } from '@inertiajs/vue3'
import { menu } from '@/routes/public/prototype'

const parts = [
	{
		name: 'Focaccia',
		hash: '#focaccia',
		photo: photos.rosemary,
		offset: 'lg:mt-28'
	},
	{
		name: 'Antipasto',
		hash: '#antipasto',
		photo: photos.antipasto,
		offset: 'lg:mt-14'
	},
	{
		name: 'Dolci',
		hash: '#dolci',
		photo: photos.bomboloni,
		offset: ''
	},
]
</script>

<!-- eslint-disable better-tailwindcss/no-unknown-classes -- the prototype styles `display` and `proto` itself -->
<template>
	<div>
		<section class="overflow-hidden bg-[#12100d] text-[#f8f6f1]">
			<div class="mx-auto grid max-w-7xl gap-10 px-5 pt-10 sm:px-8 lg:grid-cols-[1fr_1.25fr] lg:pt-0">
				<div class="self-center lg:py-24">
					<h1 class="display text-5xl leading-[1.05] sm:text-6xl xl:text-7xl">
						Roman focaccia, cut from the sheet
					</h1>
					<p class="mt-6 max-w-[38ch] text-lg text-[#cdc9bf]">
						Crisp, golden and heavy on the olive oil. Plus antipasto boards, and bomboloni filled to order.
					</p>
					<div class="mt-8 flex flex-wrap items-center gap-6">
						<Link :href="menu.url()"
							  class="rounded-lg bg-[#e6bb45] px-6 py-3.5 font-semibold text-[#12100d] hover:bg-[#f0cd6c]"
						>
							See the menu
						</Link>
						<a :href="`sms:${shop.text}`"
						   class="font-semibold underline underline-offset-4"
						>Text to pre-order</a>
					</div>
				</div>
				<div class="grid grid-cols-3 gap-2 sm:gap-4">
					<Link v-for="part in parts"
						  :key="part.name"
						  :href="menu.url() + part.hash"
						  class="group relative block h-72 overflow-hidden rounded-t-full sm:h-110 lg:h-auto lg:min-h-150"
						  :class="part.offset"
					>
						<img :src="part.photo"
							 alt=""
							 class="absolute inset-0 size-full object-cover transition-transform duration-500 group-hover:scale-105 motion-reduce:transition-none"
						>
						<span class="absolute inset-x-0 bottom-0 bg-linear-to-t from-[#12100d] to-transparent px-2 pt-20 pb-5 text-center sm:pb-8">
							<span class="display text-lg sm:text-3xl">{{ part.name }}</span>
						</span>
					</Link>
				</div>
			</div>
		</section>

		<section class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 sm:px-8 lg:grid-cols-2 lg:py-28">
			<div>
				<h2 class="display text-4xl sm:text-5xl">
					Feeding a crowd?
				</h2>
				<p class="mt-5 max-w-[46ch] text-lg text-(--soft)">
					A full sheet of focaccia serves 16 to 24. Add an antipasto board and lunch is done.
				</p>
				<Link :href="menu.url() + '#focaccia'"
					  class="mt-6 inline-block font-semibold text-(--gold) underline underline-offset-4"
				>
					Compare the sizes
				</Link>
			</div>
			<img :src="photos.barese"
				 alt="Focaccia alla Barese with tomatoes and rosemary"
				 class="h-96 w-full rounded-lg object-cover lg:h-120"
			>
		</section>

		<section class="bg-(--raised)">
			<div class="mx-auto grid max-w-7xl gap-10 px-5 py-16 sm:px-8 md:grid-cols-2">
				<div>
					<h2 class="display text-4xl">
						Come by
					</h2>
					<p class="mt-3 text-lg text-(--soft)">
						{{ shop.address }}
					</p>
				</div>
				<dl>
					<div v-for="row in shop.hours"
						 :key="row.days"
						 class="flex justify-between border-b border-(--line) py-3 text-lg"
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
