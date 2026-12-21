<script setup lang="ts">
/*
 * Stands in for a reference list's cards while the list loads: lists whose card is one identity
 * panel (a name and a line or two under it) and an actions panel, laid out `xl` 10/2.
 *
 * `leading` draws what sits before the name: an `avatar` (a 64px round image) or a `tile` (a
 * 40px icon marker). Left out, the name starts the card.
 */
import Skeleton from 'primevue/skeleton'

withDefaults(
	defineProps<{
		/** What sits before the name, if anything: a round logo, a small icon tile, or neither. */
		leading?: 'avatar' | 'tile'
		rows?: number
	}>(),
	{
		leading: undefined,
		rows: 6
	}
)
</script>

<template>
	<div class="flex flex-col gap-4">
		<div v-for="i in rows"
			 :key="i"
			 class="grid grid-cols-12 overflow-hidden rounded-xl"
		>
			<!-- Name · description -->
			<div class="col-span-12 flex items-center gap-4 bg-surface-950/50 p-6 xl:col-span-10">
				<Skeleton v-if="leading === 'avatar'"
						  shape="circle"
						  size="4rem"
				/>
				<Skeleton v-else-if="leading === 'tile'"
						  border-radius="0.5rem"
						  size="2.5rem"
				/>
				<div class="flex flex-col gap-2">
					<Skeleton height="1.5rem"
							  width="12rem"
					/>
					<Skeleton height="1rem"
							  width="18rem"
					/>
				</div>
			</div>
			<!-- Actions -->
			<div class="col-span-12 flex flex-col justify-center bg-surface-950/70 p-6 xl:col-span-2">
				<div class="flex justify-end">
					<Skeleton border-radius="0.5rem"
							  height="2.25rem"
							  width="6rem"
					/>
				</div>
			</div>
		</div>
	</div>
</template>
