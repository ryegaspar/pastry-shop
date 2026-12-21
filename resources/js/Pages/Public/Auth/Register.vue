<script setup lang="ts">
import {
	Head, Link, router
} from '@inertiajs/vue3'
import AuthenticationCard from '@/Components/Auth/AuthenticationCard.vue'
import Button from 'primevue/button'
import InputError from '@/Components/Form/InputError.vue'
import InputText from 'primevue/inputtext'
import Password from 'primevue/password'
import { login } from '@/routes/public'
import { store } from '@/routes/public/register'
import { useForm } from '@ryegaspar/wirevue'

const form = useForm({
	name: '',
	email: '',
	password: '',
	password_confirmation: '',
})

/*
 * RegisterResponse answers with where to go next: the verification notice, because email
 * verification is on and a new customer has not verified yet.
 */
function submit(): void {
	form.post<{ redirect: string }>(store.url())
		.onSuccess(response => router.visit(response.redirect))
		.onFailure(error => form.errors.record({ email: error.message }))
		.onFinally(() => {
			form.password = ''
			form.password_confirmation = ''
		})
}
</script>

<template>
	<Head title="Register" />

	<AuthenticationCard>
		<template #title>
			Create an account
		</template>

		<form class="flex flex-col gap-4"
			  @submit.prevent="submit"
		>
			<div>
				<InputText v-model="form.name"
						   placeholder="Name"
						   autocomplete="name"
						   aria-label="Name"
						   required
						   autofocus
						   fluid
				/>
				<InputError class="mt-1"
							:message="form.errors.name"
				/>
			</div>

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
						  placeholder="Password"
						  autocomplete="new-password"
						  aria-label="Password"
						  toggle-mask
						  required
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
					label="Register"
					:loading="form.processing"
			/>

			<Link :href="login.url()"
				  class="text-center text-sm hover:underline"
			>
				Already registered? Sign in
			</Link>
		</form>
	</AuthenticationCard>
</template>
