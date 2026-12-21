<script setup lang="ts">
/* A field's validation message, as recorded on `form.errors.<field>`. Renders nothing without one. */
defineProps<{ message?: string | null }>()
</script>

<template>
	<p v-if="message"
	   class="text-sm text-red-500"
	>
		{{ message }}
	</p>
</template>
