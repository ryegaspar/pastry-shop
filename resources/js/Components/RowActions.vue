<script setup lang="ts">
/*
 * The actions on a card row, as two controls that swap at xl rather than one control that
 * resizes.
 *
 * Below xl the actions panel has a row of the card to itself, so each action carries its label
 * and they share the width. Each is `flex-auto` (sized to its label, then grown) and the row
 * wraps: on a phone the panel is ~240px, and three `flex-1` buttons there got ~73px each against
 * labels up to ~128px wide, so the labels spilled out. Wrapping keeps every label whole and each
 * line still fills the panel. At xl the panel is the narrowest on the card (col-span-2 on most
 * pages) and a label like "Serial Numbers" does not fit, so they collapse to icon buttons with
 * tooltips. Each action is therefore rendered twice, hidden at the other breakpoint — there is no
 * single control that reads well at both.
 *
 * This replaced a SplitButton on every card list page. The SplitButton put everything after the
 * first action behind a chevron, which on a list whose point is drilling into rows is exactly the
 * wrong default. It is still the right control past three or four actions, which is why
 * `Products/VariantList` keeps it.
 *
 * `href` renders an Inertia `<Link>` so cmd-click opens a new tab; `command` renders a Button.
 * A Link cannot be disabled, so anything that must be blocked while a row's request is in flight
 * is a `command`. See {@link RowAction}.
 *
 * An action with a `disabledReason` sits in a span that carries the tooltip: a disabled button
 * fires no hover events, so a tooltip on the button itself would never show.
 */
import Button from 'primevue/button'
import { Link } from '@inertiajs/vue3'
import type { RowAction } from '@/types'
import { computed } from 'vue'

const props = withDefaults(
	defineProps<{
		actions: RowAction[]
		/** Disables every `command` action, for while that row's request is in flight. */
		disabled?: boolean
	}>(),
	{ disabled: false }
)

/*
 * The Link variants are styled by hand because a Link is an anchor, not a Button — PrimeVue
 * generates `p-button-{severity}` from Button's prop, so the class name is real, but nothing
 * generates it here. They are built in script rather than as a template literal in `:class`,
 * which the `better-tailwindcss/no-unknown-classes` rule cannot parse.
 */
const labelledClass = 'p-button p-button-sm p-button-outlined flex-auto whitespace-nowrap xl:hidden'

const iconClass = 'p-button p-button-text p-button-rounded p-button-icon-only'

const linkSeverityClass: Record<NonNullable<RowAction['severity']>, string> = {
	secondary: 'p-button-secondary',
	danger: 'p-button-danger'
}

/*
 * `visible: false` hides an action, the way it does in a SplitButton `model`.
 *
 * The severity fallback is resolved here rather than in the template because
 * `better-tailwindcss/no-unknown-classes` reads every string literal inside a `:class` as a class
 * name, and `action.severity ?? 'secondary'` there is reported as an unknown class `secondary`.
 */
const shownActions = computed(() => props.actions
	.filter(action => action.visible !== false)
	.map(action => {
		const severity = action.severity ?? 'secondary'

		return {
			...action,
			severity,
			labelledLinkClass: [
				labelledClass, linkSeverityClass[severity] 
			],
			iconLinkClass: [
				iconClass, linkSeverityClass[severity] 
			]
		}
	}))
</script>

<template>
	<div class="flex flex-wrap items-center gap-2 xl:flex-nowrap xl:justify-end">
		<template v-for="action in shownActions"
				  :key="action.label"
		>
			<Link v-if="action.href"
				  :class="action.labelledLinkClass"
				  :href="action.href"
			>
				<font-awesome-icon :icon="action.icon"
								   class="mr-2 size-4"
				/>
				{{ action.label }}
			</Link>
			<span v-else-if="action.disabledReason"
				  v-tooltip.top="action.disabledReason"
				  class="flex flex-auto xl:hidden"
			>
				<Button class="flex-auto whitespace-nowrap"
						disabled
						:label="action.label"
						outlined
						:severity="action.severity"
						size="small"
				>
					<template #icon>
						<font-awesome-icon :icon="action.icon"
										   class="mr-2 size-4"
						/>
					</template>
				</Button>
			</span>
			<Button v-else
					class="flex-auto whitespace-nowrap xl:hidden"
					:disabled="disabled"
					:label="action.label"
					outlined
					:severity="action.severity"
					size="small"
					@click.prevent="action.command?.()"
			>
				<template #icon>
					<font-awesome-icon :icon="action.icon"
									   class="mr-2 size-4"
					/>
				</template>
			</Button>
		</template>
		<div class="hidden flex-wrap justify-end gap-2 xl:flex">
			<template v-for="action in shownActions"
					  :key="action.label"
			>
				<Link v-if="action.href"
					  v-tooltip.top="action.label"
					  :aria-label="action.label"
					  :class="action.iconLinkClass"
					  :href="action.href"
				>
					<font-awesome-icon :icon="action.icon"
									   class="size-4"
					/>
				</Link>
				<span v-else-if="action.disabledReason"
					  v-tooltip.top="action.disabledReason"
					  class="inline-flex"
				>
					<Button :aria-label="action.label"
							disabled
							rounded
							:severity="action.severity"
							text
					>
						<template #icon>
							<font-awesome-icon :icon="action.icon"
											   class="size-4"
							/>
						</template>
					</Button>
				</span>
				<Button v-else
						v-tooltip.top="action.label"
						:aria-label="action.label"
						:disabled="disabled"
						rounded
						:severity="action.severity"
						text
						@click.prevent="action.command?.()"
				>
					<template #icon>
						<font-awesome-icon :icon="action.icon"
										   class="size-4"
						/>
					</template>
				</Button>
			</template>
		</div>
	</div>
</template>
