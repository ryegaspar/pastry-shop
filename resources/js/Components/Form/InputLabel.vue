<script setup lang="ts">

defineProps<{
	value?: string
	/** Appends a muted asterisk, rather than each page baking `*` into the label text. */
	required?: boolean
}>()

</script>

<template>
	<label class="block font-medium text-surface-600 dark:text-surface-300">
		<span v-if="value">{{ value }}</span>
		<span v-else><slot/></span>
		<span v-if="required"
			  class="ml-0.5 text-red-400"
			  aria-hidden="true"
		>*</span>
	</label>
</template>
