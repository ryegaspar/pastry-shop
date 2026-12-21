import {
	computed, getCurrentInstance, onMounted, readonly, ref
} from 'vue'

export type ColorMode = 'light' | 'dark' | 'system'

const darkQuery = '(prefers-color-scheme: dark)'
const oneYear = 60 * 60 * 24 * 365

/*
 * One state for the whole page, so every control (the sidebar column and the drawer's copy) shows
 * the same mode. It is only ever written in the browser: on the SSR server a module-level ref would
 * be shared between requests, so there it keeps its defaults.
 */
const mode = ref<ColorMode>('system')
const prefersDark = ref(false)
let isStarted = false

const isDark = computed(() => mode.value === 'dark' || (mode.value === 'system' && prefersDark.value))

function readCookie(): ColorMode {
	const value = document.cookie.match(/(?:^|;\s*)theme=([^;]*)/)?.[1]

	return value === 'light' || value === 'dark' ? value : 'system'
}

function applyMode(): void {
	document.documentElement.classList.toggle('app-dark', isDark.value)
}

/**
 * Reads the cookie and starts following the OS. Runs once, on the first mount, so hydration sees
 * the same defaults the server rendered with. While the mode is System an OS switch flips the page
 * straight away.
 */
function start(): void {
	if (isStarted) {
		return
	}

	isStarted = true
	mode.value = readCookie()

	const media = window.matchMedia(darkQuery)

	prefersDark.value = media.matches
	media.addEventListener('change', (event) => {
		prefersDark.value = event.matches

		if (mode.value === 'system') {
			applyMode()
		}
	})
}

/**
 * Sets the mode: writes the `theme` cookie that the Blade root view reads on the next request, and
 * toggles `app-dark` on `<html>` now, so the change needs no reload.
 */
function setMode(next: ColorMode): void {
	mode.value = next
	document.cookie = `theme=${next}; path=/; max-age=${oneYear}; samesite=lax`
	applyMode()
}

/**
 * The colour mode: Light, Dark, or System (follow the OS). The server renders the first paint from
 * the `theme` cookie; this keeps the page and the cookie in step afterwards.
 */
export function useColorMode() {
	if (getCurrentInstance()) {
		onMounted(start)
	}

	return {
		mode: readonly(mode),
		isDark,
		setMode,
	}
}
