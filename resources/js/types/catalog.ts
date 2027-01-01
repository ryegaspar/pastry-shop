/** A catalog category, as `CategoryResource` sends it. */
export type Category = {
	id: number
	name: string
	slug: string
	description: string | null
	/** Its place on the menu, lowest first. */
	position: number
	is_active: boolean
	products_count: number
	/** False while the category has products. */
	canDelete: boolean
}

/** One entry of a category select, as `options/categories` sends it. */
export type CategoryOption = {
	id: number
	name: string
}

/** A catalog product, as `ProductResource` sends it. */
export type Product = {
	id: number
	name: string
	slug: string
	description: string | null
	/** Its place within its category, lowest first. */
	position: number
	is_active: boolean
	category: CategoryOption
	/** Both are null when the product has no image. */
	image_url: string | null
	preview_url: string | null
	variants_count: number
	/** Lowest and highest current price in cents, null when no active variant has one. */
	price: readonly [number, number] | null
}

/** One entry in a variant's price history, as `PriceResource` sends it. */
export type Price = {
	id: number
	/** In cents. */
	amount: number
	description: string | null
	/** True on the variant's current price, of which there is at most one. */
	active: boolean
	/** False on a variant's only price. */
	canDelete: boolean
	created_at: string
}

/** One version of a product that is sold, as `VariantResource` sends it. */
export type Variant = {
	id: number
	name: string
	description: string | null
	is_active: boolean
	/** The current price in cents, null when no price is active. */
	active_price: number | null
	/** False on a product's only variant. */
	canDelete: boolean
	/** Sent only when the server loaded the price history. */
	prices?: Price[]
}
