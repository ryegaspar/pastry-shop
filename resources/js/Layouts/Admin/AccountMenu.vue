<script setup lang="ts">
import {
	computed, ref, useId
} from 'vue'
import {
	router, usePage
} from '@inertiajs/vue3'
import Menu from 'primevue/menu'
import type { MenuItem } from 'primevue/menuitem'
import { logout } from '@/routes/admin'
import { toInitials } from '@/Helpers/Helpers'

/**
 * The signed-in admin's menu (Sign out), around whatever opens it: the sidebar's account card, or
 * the top bar's initials on mobile. The slot gets the admin's name, the initials, the menu id and
 * the toggle.
 */
const page = usePage()
const menuId = useId()

const adminName = computed(() => page.props.auth.admin?.name ?? 'Admin')
const initials = computed(() => toInitials(adminName.value))

const menu = ref<InstanceType<typeof Menu>>()

const items: MenuItem[] = [
	{
		label: 'Sign out',
		icon: 'fa-right-from-bracket',
		command: () => router.post(logout.url()),
	},
]

function toggle(event: Event): void {
	menu.value?.toggle(event)
}
</script>

<template>
	<div>
		<slot :admin-name="adminName"
			  :initials="initials"
			  :menu-id="menuId"
			  :toggle="toggle"
		/>
		<Menu :id="menuId"
			  ref="menu"
			  :model="items"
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
