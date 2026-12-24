<script setup lang="ts">
/*
 * The read-only top of ProductDetail. The product's name is the page header's title, so it isn't
 * repeated here. Edit is only announced: the page owns ProductUpdateModal and reloads the product.
 */
import Button from 'primevue/button'
import type { Product } from '@/types/catalog'
import Tag from 'primevue/tag'

defineProps<{ product: Product }>()

const emit = defineEmits<{ edit: [] }>()
</script>

<template>
	<div class="flex flex-col gap-5 rounded-xl border border-surface bg-surface-0/80 p-6 sm:flex-row sm:items-start dark:bg-surface-900/60">
		<img v-if="product.preview_url"
			 :src="product.preview_url"
			 alt=""
			 class="size-32 shrink-0 rounded-lg object-cover"
		/>
		<div v-else
			 class="flex size-32 shrink-0 items-center justify-center rounded-lg bg-surface-100 text-muted-color dark:bg-surface-800"
		>
			<font-awesome-icon icon="fa-bread-slice"
							   class="size-10"
			/>
		</div>
		<div class="flex min-w-0 flex-1 flex-col gap-2">
			<div class="flex flex-wrap items-center gap-3">
				<span class="font-semibold">{{ product.category.name }}</span>
				<Tag :severity="product.is_active ? 'success' : 'secondary'"
					 :value="product.is_active ? 'Available' : 'Unavailable'"
				/>
			</div>
			<p v-if="product.description"
			   class="whitespace-pre-line break-words text-sm text-muted-color"
			>
				{{ product.description }}
			</p>
		</div>
		<Button label="Edit"
				class="shrink-0"
				@click.prevent="emit('edit')"
		>
			<template #icon>
				<font-awesome-icon icon="fa-pen-to-square"
								   class="mr-2 size-4"
				/>
			</template>
		</Button>
	</div>
</template>
