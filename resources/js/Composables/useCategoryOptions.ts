import type { CategoryOption } from '@/types/catalog'
import axios from 'axios'
import { categories as categoryOptionsRoute } from '@/routes/admin/options'
import { ref } from 'vue'

/** The categories for a select. Nothing is fetched until `loadCategories` is called. */
export default function useCategoryOptions() {
	const categoryOptions = ref<CategoryOption[]>([])
	const loadingCategories = ref(false)
	const categoriesFailed = ref(false)

	async function loadCategories() {
		loadingCategories.value = true
		categoriesFailed.value = false

		try {
			const response = await axios.get<{ data: CategoryOption[] }>(categoryOptionsRoute.url())

			categoryOptions.value = response.data.data
		} catch {
			categoriesFailed.value = true
		} finally {
			loadingCategories.value = false
		}
	}

	return {
		categoryOptions,
		loadingCategories,
		categoriesFailed,
		loadCategories
	}
}
