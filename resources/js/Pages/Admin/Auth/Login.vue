<script setup lang="ts">
import {
	Head, Link, router
} from '@inertiajs/vue3'
import AuthenticationCard from '@/Components/Auth/AuthenticationCard.vue'
import Button from 'primevue/button'
import Checkbox from 'primevue/checkbox'
import InputError from '@/Components/Form/InputError.vue'
import InputText from 'primevue/inputtext'
import Password from 'primevue/password'
import { request } from '@/routes/admin/password'
import { store } from '@/routes/admin/login'
import { useForm } from '@ryegaspar/wirevue'

/* From `Fortify::loginView()` in FortifyServiceProvider, for the admin host. */
defineProps<{
	status: string | null
}>()

const form = useForm({
	email: '',
	password: '',
	remember: false,
})

/*
 * LoginResponse answers an XHR sign-in with the URL to go to (the intended page, else the
 * dashboard). A wrong password comes back as a 422 on `email` and lands on the form by itself;
 * `onFailure` only sees what isn't a validation error, such as the rate limiter's 429.
 */
function submit(): void {
	form.post<{ redirect: string }>(store.url())
		.onSuccess(response => router.visit(response.redirect))
		.onFailure(error => form.errors.record({ email: error.message }))
		.onFinally(() => {
			form.password = ''
		})
}
</script>

<template>
	<Head title="Sign in" />

	<AuthenticationCard>
		<template #title>
			Sign in
		</template>

		<template v-if="status"
				  #message
		>
			{{ status }}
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
						   autofocus
						   fluid
				/>
				<InputError class="mt-1"
							:message="form.errors.email"
				/>
			</div>

			<div>
				<Password v-model="form.password"
						  placeholder="Password"
						  autocomplete="current-password"
						  aria-label="Password"
						  :feedback="false"
						  toggle-mask
						  required
						  fluid
				/>
				<InputError class="mt-1"
							:message="form.errors.password"
				/>
			</div>

			<div class="flex items-center justify-between text-sm">
				<label class="flex items-center gap-2">
					<Checkbox v-model="form.remember"
							  binary
					/>
					Remember me
				</label>
				<Link :href="request.url()"
					  class="hover:underline"
				>
					Forgot your password?
				</Link>
			</div>

			<Button type="submit"
					label="Sign in"
					:loading="form.processing"
			/>
		</form>
	</AuthenticationCard>
</template>
