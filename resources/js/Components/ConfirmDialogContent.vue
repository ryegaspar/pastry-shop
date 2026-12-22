<script setup lang="ts">
/**
 * The card every confirmation renders through: the admin layout's global ConfirmDialog. A body
 * richer than a string goes in the default slot.
 *
 * The icon, its colour and the accept button's severity all follow `message.severity`, so a
 * call states how grave it is once instead of pairing an icon with a button colour by hand.
 * `acceptProps` / `rejectProps` still override the label and severity of either button.
 */
import Button, { type ButtonProps } from 'primevue/button'
import {
	computed, onMounted, useTemplateRef
} from 'vue'
import type { ConfirmSeverity } from '@/types'
import type { ConfirmationOptions } from 'primevue/confirmationoptions'

const props = defineProps<{
	message: ConfirmationOptions
	acceptCallback: () => void
	rejectCallback: () => void
}>()

type ConfirmButtonProps = {
	label?: string
	severity?: ButtonProps['severity']
}

type Tone = {
	icon: string
	iconClass: string
	acceptSeverity: ButtonProps['severity']
	defaultFocus: 'accept' | 'reject'
}

/**
 * A danger confirmation focuses Cancel, so an Enter pressed out of habit does not delete
 * anything; the others focus the action they ask about.
 */
const tones: Record<ConfirmSeverity, Tone> = {
	danger: {
		icon: 'fa-solid fa-triangle-exclamation',
		iconClass: 'text-red-500',
		acceptSeverity: 'danger',
		defaultFocus: 'reject'
	},
	warn: {
		icon: 'fa-solid fa-circle-exclamation',
		iconClass: 'text-amber-500',
		acceptSeverity: 'warn',
		defaultFocus: 'accept'
	},
	question: {
		icon: 'fa-regular fa-circle-question',
		iconClass: 'text-primary-400',
		acceptSeverity: undefined,
		defaultFocus: 'accept'
	}
}

const tone = computed(() => tones[props.message.severity ?? 'question'])
const acceptProps = computed(() => (props.message.acceptProps ?? {}) as ConfirmButtonProps)
const rejectProps = computed(() => (props.message.rejectProps ?? {}) as ConfirmButtonProps)

const acceptButton = useTemplateRef<{ $el: HTMLElement }>('acceptButton')
const rejectButton = useTemplateRef<{ $el: HTMLElement }>('rejectButton')

onMounted(() => {
	const focusTarget = (props.message.defaultFocus ?? tone.value.defaultFocus) === 'reject'
		? rejectButton.value
		: acceptButton.value

	focusTarget?.$el?.focus()
})
</script>

<template>
	<div class="flex w-full max-w-md flex-col items-center rounded-xl bg-(--p-content-background) p-6 shadow-lg">
		<div class="-mt-20 inline-flex size-24 items-center justify-center rounded-full bg-emphasis shadow-md"
			 :class="tone.iconClass"
		>
			<font-awesome-icon :icon="tone.icon"
							   class="text-6xl"
			/>
		</div>
		<span class="mb-2 mt-6 block text-center text-2xl font-bold">{{ message.header }}</span>
		<div class="text-center text-muted-color">
			<slot>
				<p class="mb-0">{{ message.message }}</p>
			</slot>
		</div>
		<div class="mt-6 flex items-center gap-4">
			<Button ref="rejectButton"
					:label="rejectProps.label ?? 'Cancel'"
					:severity="rejectProps.severity ?? 'secondary'"
					class="min-w-32"
					@click.prevent="rejectCallback"
			/>
			<Button ref="acceptButton"
					:label="acceptProps.label ?? 'Ok'"
					:severity="acceptProps.severity ?? tone.acceptSeverity"
					class="min-w-32"
					@click.prevent="acceptCallback"
			/>
		</div>
	</div>
</template>
