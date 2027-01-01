/* PROTOTYPE: shared types and helpers for the throwaway Home and Menu designs. */

export type MenuVariant = {
	name: string
	description: string | null
	price: number
}

export type MenuProduct = {
	id: number
	name: string
	description: string | null
	image: string | null
	variants: MenuVariant[]
}

export type MenuCategory = {
	slug: string
	name: string
	products: MenuProduct[]
}

/* Placeholder details, so nobody testing the demo rings the shop. */
export const shop = {
	address: '123 Main Street, Medfield, MA',
	call: '508-555-0100',
	text: '508-555-0101',
	hours: [
		{
			days: 'Monday',
			open: 'Closed'
		},
		{
			days: 'Tuesday to Friday',
			open: '6 am – 4 pm'
		},
		{
			days: 'Saturday and Sunday',
			open: '8 am – 2 pm'
		},
	],
}

export const photos = {
	rosemary: '/storage/2/rosemary-focaccia.webp',
	barese: '/storage/5/focaccia-alla-barese.webp',
	onion: '/storage/6/caramelized-onion-mozzarella-focaccia.webp',
	bomboloni: '/storage/7/plain-bomboloni.webp',
	filled: '/storage/8/bright-fruit-preserves-bomboloni.webp',
	muffins: '/storage/9/orange-flavored-italian-muffin.webp',
	antipasto: '/storage/11/antipasto-board.webp',
}

/** The flavour alone, since the section heading already says what it is. */
export const flavour = (name: string) => name.replace(/ (Focaccia|Bomboloni|Italian Muffin)$/, '')

export const productsOf = (categories: MenuCategory[], slug: string) => categories.find(category => category.slug === slug)?.products ?? []
