<script setup lang="ts">
import type { MenuSize } from '@/types/menu'
import { computed } from 'vue'
import { toCurrencyFromCents } from '@/Helpers/Helpers'

/** One radio option per size, each with a drawing of the sheet cut into squares. */
const props = defineProps<{ sizes: MenuSize[] }>()
/** The chosen size's name. */
const selected = defineModel<string>({ required: true })

type Cut = { columns: number, rows: number }

const cuts: Record<string, Cut> = {
	'Regular': {
		columns: 3,
		rows: 2,
	},
	'Large': {
		columns: 4,
		rows: 3,
	},
	'Full sheet': {
		columns: 6,
		rows: 4,
	},
}

/* Squares are 10 units apart and sit on the bottom edge of a 60 by 40 drawing, so sizes compare. */
const squares = ({
	columns, rows 
}: Cut) => Array.from({ length: columns * rows }, (_, index) => ({
	x: index % columns * 10,
	y: 40 - (Math.floor(index / columns) + 1) * 10,
}))

const options = computed(() => props.sizes.map((size) => {
	const cut = cuts[size.name]

	return {
		...size,
		squares: cut ? squares(cut) : [],
	}
}))
const hasDrawings = computed(() => options.value.some(option => option.squares.length))
</script>

<template>
	<fieldset class="min-w-0">
		<legend class="sr-only">
			Focaccia size
		</legend>
		<div class="grid grid-cols-3 gap-2 sm:gap-4">
			<label v-for="option in options"
				   :key="option.name"
				   class="relative flex cursor-pointer flex-col rounded-lg border-2 p-3 transition-colors has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-primary sm:p-5"
				   :class="option.name === selected ? 'border-primary bg-surface-50 dark:bg-surface-800' : 'border-surface hover:border-surface-400'"
			>
				<input v-model="selected"
					   type="radio"
					   name="focaccia-size"
					   :value="option.name"
					   class="sr-only"
				>
				<svg v-if="hasDrawings"
					 viewBox="0 0 60 40"
					 class="mb-4 w-full max-w-44 transition-colors"
					 :class="option.name === selected ? 'fill-primary' : 'fill-surface-300 dark:fill-surface-600'"
					 aria-hidden="true"
				>
					<rect v-for="square in option.squares"
						  :key="`${square.x}-${square.y}`"
						  :x="square.x"
						  :y="square.y"
						  width="9"
						  height="9"
						  rx="0.6"
					/>
				</svg>
				<span class="font-semibold">{{ option.name }}</span>
				<span v-if="option.description"
					  class="text-sm text-muted-color"
				>
					{{ option.description }}
				</span>
				<span class="mt-auto pt-1 text-xl font-semibold sm:text-2xl">{{ toCurrencyFromCents(option.price) }}</span>
			</label>
		</div>
	</fieldset>
</template>
