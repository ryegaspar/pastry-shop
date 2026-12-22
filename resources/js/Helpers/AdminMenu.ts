import {
	categories, dashboard, products
} from '@/routes/admin'

export type AdminMenuItem = {
	label: string
	icon: string
	to: string
	/** The Inertia page components that light this item up. */
	component: string[]
}

export type AdminMenuGroup = {
	label: string
	items: AdminMenuItem[]
}

/**
 * The admin sidebar, grouped by intent. Add a group per area of the app; every icon used here must
 * be in the `icons({ include })` list in vite.config.ts.
 */
export const adminMenu: AdminMenuGroup[] = [
	{
		label: 'General',
		items: [
			{
				label: 'Dashboard',
				icon: 'fa-home',
				to: dashboard.url(),
				component: [ 'Admin/Dashboard' ],
			},
		],
	},
	{
		label: 'Catalog',
		items: [
			{
				label: 'Categories',
				icon: 'fa-layer-group',
				to: categories.url(),
				component: [ 'Admin/Catalog/Categories' ],
			},
			{
				label: 'Products',
				icon: 'fa-bread-slice',
				to: products.url(),
				component: [
					'Admin/Catalog/Products', 'Admin/Catalog/ProductDetail'
				],
			},
		],
	},
]
