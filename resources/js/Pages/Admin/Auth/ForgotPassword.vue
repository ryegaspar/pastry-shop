<script setup lang="ts">
import {
	Head, Link
} from '@inertiajs/vue3'
import AuthenticationCard from '@/Components/Auth/AuthenticationCard.vue'
import Button from 'primevue/button'
import InputError from '@/Components/Form/InputError.vue'
import InputText from 'primevue/inputtext'
import { email } from '@/routes/admin/password'
import { login } from '@/routes/admin'
import { ref } from 'vue'
import { useForm } from '@ryegaspar/wirevue'

/* From `Fortify::requestPasswordResetLinkView()` in FortifyServiceProvider, for the admin host. */
const props = defineProps<{
	status: string | null
}>()

const message = ref(props.status)

const form = useForm({ email: '' })

function submit(): void {
	form.post<{ message: string }>(email.url())
		.onSuccess(response => {
			message.value = response.message
		})
		.onFailure(error => form.errors.record({ email: error.message }))
}
</script>

<template>
	<Head title="Forgot password" />

	<AuthenticationCard full-screen>
		<template #title>
			Forgot your password?
		</template>

		<template v-if="message"
				  #message
		>
			{{ message }}
		</template>

		<form class="flex flex-col gap-4"
			  @submit.prevent="submit"
		>
			<p class="text-sm text-muted-color">
				Enter your email address and we will send you a link to choose a new password.
			</p>

			<div>
				<InputText v-model="form.email"
						   type="email"
						   placeholder="Email"
						   autocomplete="username"
						   aria-label="Email"
						   required
						   autofocus
						   fluid
				/>
				<InputError class="mt-1"
							:message="form.errors.email"
				/>
			</div>

			<Button type="submit"
					label="Email reset link"
					:loading="form.processing"
			/>

			<Link :href="login.url()"
				  class="text-center text-sm hover:underline"
			>
				Back to sign in
			</Link>
		</form>
	</AuthenticationCard>
</template>
