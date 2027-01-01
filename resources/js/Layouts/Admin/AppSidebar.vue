<script setup lang="ts">
import {
	Link, usePage
} from '@inertiajs/vue3'
import {
	computed, ref
} from 'vue'
import AccountMenu from '@/Layouts/Admin/AccountMenu.vue'
import type { AdminMenuItem } from '@/Helpers/AdminMenu'
import Button from 'primevue/button'
import type { ColorMode } from '@/Composables/useColorMode'
import Menu from 'primevue/menu'
import type { MenuItem } from 'primevue/menuitem'
import SelectButton from 'primevue/selectbutton'
import { adminMenu } from '@/Helpers/AdminMenu'
import { useColorMode } from '@/Composables/useColorMode'

/**
 * The sidebar, in full or (on desktop, collapsed) as an icon rail. The rail is drawn by CSS through
 * the `rail:` variant, so it is right on the first paint; `collapsed` only adds what CSS can't: the
 * toggle's label and the icons' tooltips. The drawer's copy is never collapsed; it passes `inDrawer`,
 * so its toggle reads as "Close menu".
 */
const props = withDefaults(defineProps<{
	collapsed?: boolean
	/** Rendered in the mobile drawer, where the toggle closes the drawer instead of collapsing. */
	inDrawer?: boolean
}>(), {
	collapsed: false,
	inDrawer: false,
})

const emit = defineEmits<{
	/** The toggle: the layout narrows or widens the column, or closes the drawer on mobile. */
	toggle: []
	navigate: []
}>()

const page = usePage()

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

/** The rail's colour-mode button: its icon shows the current mode, and it opens the three choices. */
const modeMenu = ref<InstanceType<typeof Menu>>()
const currentModeOption = computed(() => modeOptions.find(option => option.value === mode.value) ?? modeOptions[2] as ModeOption)
const modeMenuItems = computed<MenuItem[]>(() => modeOptions.map(option => ({
	label: option.label,
	icon: option.icon,
	class: option.value === mode.value ? 'font-semibold' : '',
	command: () => setMode(option.value),
})))

function isActive(item: AdminMenuItem): boolean {
	return item.component.includes(page.component)
}

/** A tooltip only on the rail, where the labels are hidden. */
function railTooltip(label: string): string | undefined {
	return props.collapsed ? label : undefined
}
</script>

<template>
	<div class="flex h-full flex-col gap-6 px-4 pb-5 pt-4">
		<!-- pt-4 keeps the toggle on the same square whether the sidebar is full or a rail, so toggling needs no mouse travel. -->
		<div>
			<Button v-tooltip.right="railTooltip('Expand menu')"
					data-sidebar-toggle
					text
					rounded
					severity="secondary"
					:aria-label="inDrawer ? 'Close menu' : (collapsed ? 'Expand menu' : 'Collapse menu')"
					:aria-expanded="inDrawer ? undefined : !collapsed"
					@click="emit('toggle')"
			>
				<template #icon>
					<!-- One chevron, turned to point right on the rail: Font Awesome's own CSS outranks `hidden`, so two icons can't be swapped. -->
					<font-awesome-icon icon="fa-chevron-left"
									   class="transition-transform duration-200 rail:rotate-180"
					/>
				</template>
			</Button>
		</div>

		<nav class="flex flex-1 flex-col gap-5 overflow-y-auto rail:gap-3">
			<div v-for="(group, index) in adminMenu"
				 :key="group.label"
			>
				<div class="mb-1.5 px-3 text-xs font-semibold uppercase tracking-wider text-muted-color rail:hidden">
					{{ group.label }}
				</div>
				<div v-if="index > 0"
					 class="mx-auto mb-3 hidden w-6 border-t border-surface rail:block"
				/>
				<ul class="flex flex-col gap-0.5">
					<li v-for="item in group.items"
						:key="item.to"
					>
						<Link v-tooltip.right="railTooltip(item.label)"
							  :href="item.to"
							  :class="isActive(item)
								  ? 'bg-highlight font-semibold'
								  : 'text-muted-color hover:bg-emphasis hover:text-color'"
							  :aria-current="isActive(item) ? 'page' : undefined"
							  :aria-label="item.label"
							  class="flex items-center gap-3 rounded-xl px-3 py-2 transition-colors rail:size-10 rail:justify-center rail:p-0"
							  @click="emit('navigate')"
						>
							<font-awesome-icon :icon="item.icon"
											   class="w-4"
											   :class="isActive(item) ? 'text-primary' : ''"
							/>
							<span class="rail:hidden">{{ item.label }}</span>
						</Link>
					</li>
				</ul>
			</div>
		</nav>

		<div class="flex flex-col gap-3">
			<div class="rail:hidden">
				<SelectButton :allow-empty="false"
							  :model-value="mode"
							  :options="modeOptions"
							  :pt="{ root: { class: 'flex w-full' }, pcToggleButton: { root: { class: 'flex-1' } } }"
							  aria-label="Colour mode"
							  option-label="label"
							  option-value="value"
							  size="small"
							  @update:model-value="setMode"
				/>
			</div>
			<div class="hidden rail:block">
				<Button v-tooltip.right="railTooltip(`Colour mode: ${currentModeOption.label}`)"
						text
						rounded
						severity="secondary"
						:aria-label="`Colour mode: ${currentModeOption.label}`"
						aria-haspopup="true"
						@click="modeMenu?.toggle($event)"
				>
					<template #icon>
						<font-awesome-icon :icon="currentModeOption.icon" />
					</template>
				</Button>
				<Menu ref="modeMenu"
					  :model="modeMenuItems"
					  popup
				>
					<template #itemicon="{ item }">
						<font-awesome-icon :icon="item.icon as string"
										   class="w-4"
						/>
					</template>
				</Menu>
			</div>

			<AccountMenu v-slot="{ adminName, initials, menuId, toggle }">
				<button v-tooltip.right="railTooltip(adminName)"
						type="button"
						class="flex w-full cursor-pointer items-center gap-3 rounded-2xl bg-emphasis p-3 text-left transition-colors hover:bg-highlight rail:bg-transparent rail:p-0"
						aria-haspopup="true"
						:aria-controls="menuId"
						:aria-label="`Account menu: ${adminName}`"
						@click="toggle"
				>
					<span class="inline-flex size-10 shrink-0 items-center justify-center rounded-xl bg-primary font-semibold text-primary-contrast">
						{{ initials }}
					</span>
					<span class="min-w-0 flex-1 rail:hidden">
						<span class="block text-xs text-muted-color">Signed in as</span>
						<span class="block truncate font-semibold text-color">{{ adminName }}</span>
					</span>
					<span class="text-xs text-muted-color rail:hidden">
						<font-awesome-icon icon="fa-chevron-up" />
					</span>
				</button>
			</AccountMenu>
		</div>
	</div>
</template>
