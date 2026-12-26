<script setup lang="ts">
import {
	acceptedImageAccept, acceptedImageLabelText, formatFileSize,
	isAcceptedImage, isAcceptedImageSize, maxImageSizeMb
} from '@/Helpers/ImageFormats'
import {
	computed, onBeforeUnmount, ref, watch
} from 'vue'
import InputError from '@/Components/Form/InputError.vue'

/**
 * A single-image picker. It uploads nothing itself: it stages a `File` for the owning form to send
 * as ordinary multipart.
 *
 * Two models, because "no file in the payload" is ambiguous on an edit form. `file` is what the
 * admin picked; `remove` is set when they cleared the saved image without picking a replacement.
 * With one model, every unrelated edit would read as a request to delete the image. A create form
 * has no saved image, so it can leave `remove` unbound.
 */
const file = defineModel<File | null>('file', { required: true })
const remove = defineModel<boolean>('remove', { default: false })

const props = withDefaults(defineProps<{
	/** The id of the file input, for the owning form's label. */
	inputId?: string
	/** The preview URL of the image the server already has. */
	existing?: string | null
	/** The owning form's error for this field. */
	error?: string
	label?: string
	disabled?: boolean
}>(), {
	inputId: undefined,
	existing: null,
	error: undefined,
	label: 'Image'
})

const stagedPreview = ref<string | null>(null)
const isDragging = ref(false)
const rejection = ref<string | null>(null)

/** The staged file wins: it is what will be saved if the form is submitted now. */
const previewUrl = computed(() => stagedPreview.value ?? (remove.value ? null : props.existing))

function stage(candidate: File | undefined): void {
	if (!candidate || props.disabled) {
		return
	}

	if (!isAcceptedImage(candidate)) {
		rejection.value = `That file is not supported. Use ${acceptedImageLabelText}.`

		return
	}

	if (!isAcceptedImageSize(candidate)) {
		rejection.value = `That file is too large. Use one up to ${maxImageSizeMb} MB.`

		return
	}

	rejection.value = null
	revokeStaged()
	stagedPreview.value = URL.createObjectURL(candidate)
	file.value = candidate

	// Picking a replacement is not a removal, whatever was clicked before.
	remove.value = false
}

function onSelected(event: Event): void {
	const target = event.target as HTMLInputElement

	stage(target.files?.[0])

	// Cleared so re-picking the same file still fires a change event.
	target.value = ''
}

function onDrop(event: DragEvent): void {
	isDragging.value = false
	stage(event.dataTransfer?.files[0])
}

function clear(): void {
	// Clearing a new pick brings the saved image back; clearing the saved image removes it.
	remove.value = file.value === null && props.existing !== null
	revokeStaged()
	file.value = null
	rejection.value = null
}

function revokeStaged(): void {
	if (stagedPreview.value) {
		URL.revokeObjectURL(stagedPreview.value)
		stagedPreview.value = null
	}
}

/*
 * A form reset sets `file` back to null without going through clear(), which would otherwise leave
 * the previous preview on screen and its object URL leaked.
 */
watch(file, value => {
	if (value === null) {
		revokeStaged()
	}
})

onBeforeUnmount(revokeStaged)
</script>

<template>
	<div>
		<div class="flex items-start gap-3">
			<div class="relative shrink-0">
				<img v-if="previewUrl"
					 :src="previewUrl"
					 alt=""
					 class="size-24 rounded-lg border border-surface bg-surface-100 object-contain dark:bg-surface-800"
				>
				<div v-else
					 class="flex size-24 items-center justify-center rounded-lg border border-dashed border-surface-300 bg-surface-100 text-muted-color dark:border-surface-600 dark:bg-surface-800"
				>
					<font-awesome-icon icon="fa-image"
									   class="size-7"
					/>
				</div>
				<button v-if="previewUrl && !disabled"
						type="button"
						aria-label="Remove image"
						title="Remove image"
						class="absolute -right-2 -top-2 flex size-6 cursor-pointer items-center justify-center rounded-full bg-red-600 text-white hover:bg-red-500"
						@click="clear"
				>
					<font-awesome-icon icon="fa-xmark"
									   class="size-3"
					/>
				</button>
			</div>

			<label class="flex min-h-24 flex-1 cursor-pointer flex-col items-center justify-center rounded-lg border border-dashed px-3 py-2 text-center transition-colors focus-within:border-primary"
				   :class="[
					   isDragging ? 'border-primary bg-primary/10' : 'border-surface-300 hover:border-surface-400 dark:border-surface-600 dark:hover:border-surface-500',
					   disabled ? 'pointer-events-none opacity-50' : ''
				   ]"
				   @dragover.prevent="isDragging = true"
				   @dragleave.prevent="isDragging = false"
				   @drop.prevent="onDrop"
			>
				<input :id="inputId"
					   type="file"
					   class="sr-only"
					   :accept="acceptedImageAccept"
					   :disabled="disabled"
					   @change="onSelected"
				>
				<font-awesome-icon icon="fa-cloud-arrow-up"
								   class="size-5 text-muted-color"
				/>
				<span class="mt-1 text-sm">
					Drop {{ label.toLowerCase() }} here or <span class="text-primary underline">browse</span>
				</span>
				<span class="mt-0.5 text-xs text-muted-color">{{ acceptedImageLabelText }}, up to {{ maxImageSizeMb }} MB</span>
			</label>
		</div>

		<p v-if="file"
		   class="mt-1 truncate text-xs text-muted-color"
		>
			{{ file.name }} ({{ formatFileSize(file.size) }})
		</p>

		<InputError class="mt-1"
					:message="rejection ?? error"
		/>
	</div>
</template>
