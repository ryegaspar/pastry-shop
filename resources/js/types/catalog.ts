/** A catalog category, as `CategoryResource` sends it. */
export type Category = {
	id: number
	name: string
	slug: string
	description: string | null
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
	is_active: boolean
	category: CategoryOption
	/** Both are null when the product has no image. */
	image_url: string | null
	preview_url: string | null
	variants_count: number
	/** Lowest and highest current price in cents, null when no active variant has one. */
	price: readonly [number, number] | null
}
