/** One version of a menu product that is on sale. */
export type MenuVariant = {
	/** "Default" on a product sold in one form. */
	name: string
	description: string | null
	/** In cents. */
	price: number
}

/** A product on the public menu, as `MenuProductResource` sends it. */
export type MenuProduct = {
	id: number
	name: string
	/** The name without its category's: "Margherita" for "Margherita Focaccia". */
	short_name: string
	description: string | null
	/** Null when the product has no image. */
	image_url: string | null
	/** At least one, from cheapest to dearest. */
	variants: MenuVariant[]
}

export type MenuCategory = {
	id: number
	name: string
	/** The introduction under the category's heading. */
	description: string | null
	products: MenuProduct[]
}

/** A size most of a section's products come in. */
export type MenuSize = {
	name: string
	description: string | null
	/** The price most products have for it, in cents. A product's own variant may differ. */
	price: number
}

/** One section of the public menu, as `MenuSections` sends it. */
export type MenuSection = {
	/** Also the section's anchor on the page. */
	key: string
	name: string
	layout: 'sizes' | 'feature' | 'dolci' | 'list'
	categories: MenuCategory[]
	/** Sent only with the `sizes` layout, from cheapest to dearest. Empty when no size is shared. */
	sizes?: MenuSize[]
}
