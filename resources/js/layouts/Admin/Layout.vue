<script lang="ts" setup>
import {
	Button, ConfirmDialog, Drawer, Toast
} from 'primevue'
import {
	nextTick, onBeforeUnmount, onMounted, ref
} from 'vue'
import AccountMenu from '@/Layouts/Admin/AccountMenu.vue'
import AppSidebar from '@/Layouts/Admin/AppSidebar.vue'
import { isAppBooted } from '@/Helpers/AppBoot'

/** Above this width the sidebar is a column that collapses; below it, a drawer. Matches app.css. */
const desktopQuery = '(min-width: 992px)'
const oneYear = 60 * 60 * 24 * 365

const isDrawerVisible = ref(false)

/**
 * Fade the page in when the layout itself mounts during a visit (signing in from the layout-less
 * login page), but not on the first page load, which is already painted and would flicker.
 */
const fadeInOnMount = isAppBooted()

/**
 * Desktop collapse narrows the sidebar to an icon rail. The class on `<html>` is the source of
 * truth: the server renders it from the `sidebar_state` cookie (admin.blade.php), so the rail is
 * there on the first paint, and CSS draws it. `isSidebarCollapsed` mirrors the class once mounted,
 * for what CSS can't do (the toggle's label, the rail's tooltips).
 */
const isSidebarCollapsed = ref(false)

function toggleSidebar(): void {
	isSidebarCollapsed.value = !isSidebarCollapsed.value
	document.documentElement.classList.toggle('sidebar-collapsed', isSidebarCollapsed.value)
	document.cookie = `sidebar_state=${isSidebarCollapsed.value ? 'collapsed' : 'expanded'}; path=/; max-age=${oneYear}; samesite=lax`
}

/** A drawer left open while the window widens past the breakpoint would sit over the column. */
let desktopMedia: MediaQueryList | null = null

function closeDrawer(): void {
	isDrawerVisible.value = false
}

onMounted(() => {
	isSidebarCollapsed.value = document.documentElement.classList.contains('sidebar-collapsed')
	desktopMedia = window.matchMedia(desktopQuery)
	desktopMedia.addEventListener('change', closeDrawer)
})

onBeforeUnmount(() => desktopMedia?.removeEventListener('change', closeDrawer))

const confirmAcceptButtonRef = ref()
const confirmRejectButtonRef = ref()
</script>

<template>
	<div class="flex min-h-screen bg-surface-50 text-color dark:bg-surface-950">
		<Toast />
		<div class="app-sidebar-column shrink-0">
			<aside class="app-sidebar sticky top-0 h-screen border-r border-surface bg-(--p-content-background)">
				<AppSidebar :collapsed="isSidebarCollapsed"
							@toggle="toggleSidebar"
				/>
			</aside>
		</div>
		<Drawer v-model:visible="isDrawerVisible"
				class="!w-[264px]"
		>
			<template #container>
				<AppSidebar in-drawer
							@toggle="closeDrawer"
							@navigate="closeDrawer"
				/>
			</template>
		</Drawer>
		<div class="flex min-w-0 flex-1 flex-col">
			<!-- Mobile only: the drawer's trigger and the account initials. Desktop has no top bar. -->
			<header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-surface bg-surface-50/85 px-4 backdrop-blur min-[992px]:hidden dark:bg-surface-950/85">
				<Button text
						rounded
						severity="secondary"
						aria-label="Open menu"
						@click="isDrawerVisible = true"
				>
					<template #icon>
						<font-awesome-icon icon="fa-bars" />
					</template>
				</Button>
				<AccountMenu v-slot="{ initials, menuId, toggle }"
							 class="ml-auto"
				>
					<button type="button"
							class="inline-flex size-9 cursor-pointer items-center justify-center rounded-xl bg-primary text-sm font-semibold text-primary-contrast"
							aria-haspopup="true"
							:aria-controls="menuId"
							aria-label="Account menu"
							@click="toggle"
					>
						{{ initials }}
					</button>
				</AccountMenu>
			</header>
			<div class="flex-1 p-4 lg:p-8">
				<div class="mx-auto w-full max-w-[1440px]">
					<transition :appear="fadeInOnMount"
								enter-active-class="transition-opacity duration-500"
								enter-from-class="opacity-5"
								enter-to-class="opacity-100"
								leave-active-class="transition-opacity duration-300"
								leave-from-class="opacity-100"
								leave-to-class="opacity-5"
								mode="out-in"
					>
						<main :key="$page.url">
							<slot />
						</main>
					</transition>
				</div>
			</div>
		</div>
		<ConfirmDialog group="default-confirm">
			<template #container="{ message, acceptCallback, rejectCallback }">
				<div class="flex max-w-sm flex-col items-center rounded-xl bg-(--p-content-background) p-6">
					<div class="-mt-20 inline-flex size-24 items-center justify-center rounded-full bg-emphasis text-red-500">
						<font-awesome-icon class="text-6xl"
										   icon="fa-triangle-exclamation"
						/>
					</div>
					<span class="mb-2 mt-6 block text-2xl font-bold">{{ message.header }}</span>
					<p class="mb-0 text-center">
						{{ message.message }}
					</p>
					<div class="mt-6 flex items-center gap-4">
						<Button ref="confirmRejectButtonRef"
								:label="message.rejectProps?.label ?? 'Cancel'"
								:severity="message.rejectProps?.severity ?? 'secondary'"
								class="min-w-32"
								@click.prevent="rejectCallback"
						/>
						<Button ref="confirmAcceptButtonRef"
								:label="message.acceptProps?.label ?? 'Ok'"
								:severity="message.acceptProps?.severity ?? 'primary'"
								class="min-w-32"
								@click.prevent="acceptCallback"
						/>
					</div>
				</div>
				<span v-if="(nextTick(() => {
						if (message.defaultFocus === 'accept') {
							confirmAcceptButtonRef?.$el?.focus()
						} else if (message.defaultFocus === 'reject') {
							confirmRejectButtonRef?.$el?.focus()
						}
					}), false)
					"
				/>
			</template>
		</ConfirmDialog>
	</div>
</template>
