<script setup lang="ts">
import {
	Head, router
} from '@inertiajs/vue3'
import AuthenticationCard from '@/Components/Auth/AuthenticationCard.vue'
import Button from 'primevue/button'
import InputError from '@/Components/Form/InputError.vue'
import InputText from 'primevue/inputtext'
import Password from 'primevue/password'
import { login } from '@/routes/admin'
import { update } from '@/routes/admin/password'
import { useForm } from '@ryegaspar/wirevue'

/* From `Fortify::resetPasswordView()` in FortifyServiceProvider, for the admin host. */
const props = defineProps<{
	email: string
	token: string
}>()

const form = useForm({
	token: props.token,
	email: props.email,
	password: '',
	password_confirmation: '',
})

function submit(): void {
	form.post(update.url())
		.onSuccess(() => router.visit(login.url()))
		.onFailure(error => form.errors.record({ email: error.message }))
		.onFinally(() => {
			form.password = ''
			form.password_confirmation = ''
		})
}
</script>

<template>
	<Head title="Reset password" />

	<AuthenticationCard full-screen>
		<template #title>
			Choose a new password
		</template>

		<form class="flex flex-col gap-4"
			  @submit.prevent="submit"
		>
			<div>
				<InputText v-model="form.email"
						   type="email"
						   placeholder="Email"
						   autocomplete="username"
						   aria-label="Email"
						   required
						   fluid
				/>
				<InputError class="mt-1"
							:message="form.errors.email"
				/>
			</div>

			<div>
				<Password v-model="form.password"
						  placeholder="New password"
						  autocomplete="new-password"
						  aria-label="New password"
						  toggle-mask
						  required
						  autofocus
						  fluid
				/>
				<InputError class="mt-1"
							:message="form.errors.password"
				/>
			</div>

			<div>
				<Password v-model="form.password_confirmation"
						  placeholder="Confirm password"
						  autocomplete="new-password"
						  aria-label="Confirm password"
						  :feedback="false"
						  toggle-mask
						  required
						  fluid
				/>
			</div>

			<Button type="submit"
					label="Reset password"
					:loading="form.processing"
			/>
		</form>
	</AuthenticationCard>
</template>
