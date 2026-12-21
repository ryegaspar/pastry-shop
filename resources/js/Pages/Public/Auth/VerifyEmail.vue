<script setup lang="ts">
import {
	Head, router
} from '@inertiajs/vue3'
import AuthenticationCard from '@/Components/Auth/AuthenticationCard.vue'
import Button from 'primevue/button'
import { logout } from '@/routes/public'
import { ref } from 'vue'
import { send } from '@/routes/public/verification'
import { useForm } from '@ryegaspar/wirevue'

/*
 * From `Fortify::verifyEmailView()` in FortifyServiceProvider. `linkSent` is true straight after a
 * resend that went through a full page load; a resend from this page sets it locally.
 */
const props = defineProps<{
	linkSent: boolean
}>()

const isLinkSent = ref(props.linkSent)

const form = useForm({})

function resend(): void {
	form.post(send.url())
		.onSuccess(() => {
			isLinkSent.value = true
		})
		.onFailure(() => {
			isLinkSent.value = false
		})
}
</script>

<template>
	<Head title="Verify your email" />

	<AuthenticationCard>
		<template #title>
			Verify your email
		</template>

		<template v-if="isLinkSent"
				  #message
		>
			A new verification link has been sent to your email address.
		</template>

		<div class="flex flex-col gap-4">
			<p class="text-sm text-muted-color">
				Before continuing, open the link we just emailed you. If it didn't arrive, we can send another.
			</p>

			<Button label="Resend verification email"
					:loading="form.processing"
					@click="resend"
			/>

			<Button label="Sign out"
					severity="secondary"
					text
					@click="router.post(logout.url())"
			/>
		</div>
	</AuthenticationCard>
</template>
