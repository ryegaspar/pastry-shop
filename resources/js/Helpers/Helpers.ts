import { isAxiosError } from 'axios'

/** Up to two letters: the first of each of the first two words ("Jane Doe" → "JD"). */
export function toInitials(name: string): string {
	return name
		.split(/\s+/)
		.filter(Boolean)
		.slice(0, 2)
		.map(word => word[0])
		.join('')
		.toUpperCase()
}

/** A whole-currency amount for display, e.g. 1234.5 → "$1,234.50". */
export function toCurrency(amount: number, currency = 'USD', locale = 'en-US'): string {
	return new Intl.NumberFormat(locale, {
		style: 'currency',
		currency,
	}).format(amount)
}

/** An amount in cents, as the server stores prices, for display, e.g. 1650 → "$16.50". */
export function toCurrencyFromCents(cents: number): string {
	return toCurrency(cents / 100)
}

/** A date for display in lists, e.g. "Dec 20, 2026". Accepts an ISO string or a Date. */
export function toShortDate(value: string | Date | null, locale = 'en-US'): string {
	if (value === null) {
		return ''
	}

	return new Intl.DateTimeFormat(locale, {
		month: 'short',
		day: 'numeric',
		year: 'numeric',
	}).format(typeof value === 'string' ? new Date(value) : value)
}

/** The server's `message` from a failed request (a 409's reason, say), else the error's own. */
export function toErrorMessage(err: unknown, fallback: string = 'Something went wrong.'): string {
	const responseMessage = isAxiosError<{ message?: string }>(err) ? err.response?.data.message : undefined

	return responseMessage ?? (err instanceof Error ? err.message : fallback)
}
