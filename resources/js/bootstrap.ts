import type { AxiosError } from 'axios'
import axios from 'axios'

/*
 * Axios sends the CSRF token as a header off the XSRF cookie by itself. There is no global
 * `window.axios`: every consumer does its own `import axios from 'axios'`, and every import
 * resolves to this same default instance, so the interceptor below applies to all of them.
 *
 * A 401 means the session ended, so go to this host's sign-in page. A 419 means the session's
 * CSRF token went stale: refresh it and replay the request once. `err.response` is absent on a
 * network failure, so the checks read through it rather than assuming a response came back.
 */
axios.interceptors.response.use(response => response, async (err: AxiosError) => {
	if (err.response?.status === 401) {
		window.location.href = '/login'
	}

	if (err.response?.status === 419 && err.config) {
		await axios.get('/csrf-token')

		return axios(err.config)
	}

	return Promise.reject(err)
})

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
