import { useToast } from 'primevue/usetoast'

/** The success and error messages shown in the corner of the page. */
export default function useToasts() {
	const toast = useToast()

	function successToast(message: string) {
		toast.add({
			severity: 'success',
			summary: 'Success',
			detail: message,
			life: 3000
		})
	}

	function errorToast(message: string) {
		toast.add({
			severity: 'error',
			summary: 'Error',
			detail: message,
			life: 3000
		})
	}

	return {
		successToast,
		errorToast
	}
}
