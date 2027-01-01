<script setup lang="ts">
import {
	computed, ref
} from 'vue'
import Button from 'primevue/button'
import type { ColorMode } from '@/Composables/useColorMode'
import Menu from 'primevue/menu'
import type { MenuItem } from 'primevue/menuitem'
import { useColorMode } from '@/Composables/useColorMode'

/** The header's colour-mode button: its icon shows the current mode, and it opens the three choices. */
const {
	mode, setMode
} = useColorMode()

type ModeOption = { label: string, value: ColorMode, icon: string }

const modeOptions: ModeOption[] = [
	{
		label: 'Light',
		value: 'light',
		icon: 'fa-sun',
	},
	{
		label: 'Dark',
		value: 'dark',
		icon: 'fa-moon',
	},
	{
		label: 'System',
		value: 'system',
		icon: 'fa-circle-half-stroke',
	},
]

const menu = ref<InstanceType<typeof Menu>>()
const currentOption = computed(() => modeOptions.find(option => option.value === mode.value) ?? modeOptions[2] as ModeOption)
const menuItems = computed<MenuItem[]>(() => modeOptions.map(option => ({
	label: option.label,
	icon: option.icon,
	class: option.value === mode.value ? 'font-semibold' : '',
	command: () => setMode(option.value),
})))
</script>

<template>
	<div>
		<Button text
				rounded
				severity="secondary"
				:aria-label="`Colour mode: ${currentOption.label}`"
				aria-haspopup="true"
				@click="menu?.toggle($event)"
		>
			<template #icon>
				<font-awesome-icon :icon="currentOption.icon" />
			</template>
		</Button>
		<Menu ref="menu"
			  :model="menuItems"
			  popup
		>
			<template #itemicon="{ item }">
				<font-awesome-icon :icon="item.icon as string"
								   class="w-4"
				/>
			</template>
		</Menu>
	</div>
</template>
