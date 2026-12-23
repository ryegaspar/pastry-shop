<script setup lang="ts">
/**
 * A PrimeVue InputNumber that writes its model while you type.
 *
 * InputNumber only reaches its own `writeValue` from blur, Tab/Enter, Home/End, the clear button
 * and the spinners, so anything watching the bound value — a Save button gated on a form's
 * dirtiness, a live total — sees nothing until focus leaves the field. Its `input` event does fire
 * on every accepted keystroke, so re-emitting that as a model update keeps the value current.
 * Props, attributes and events not named here fall through to InputNumber untouched.
 */
import InputNumber from 'primevue/inputnumber'
import type { InputNumberInputEvent } from 'primevue/inputnumber'

defineProps<{
	modelValue?: number | null
}>()

const emit = defineEmits<{
	'update:modelValue': [value: number]
}>()

/** `value` is typed `string | number | undefined` upstream, but InputNumber parses before emitting. */
function writeModel(event: InputNumberInputEvent): void {
	emit('update:modelValue', event.value as number)
}
</script>

<template>
	<InputNumber :model-value="modelValue"
				 @input="writeModel"
				 @update:model-value="emit('update:modelValue', $event)"
	/>
</template>
