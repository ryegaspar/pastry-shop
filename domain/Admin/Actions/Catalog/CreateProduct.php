<?php

declare(strict_types=1);

namespace Domain\Admin\Actions\Catalog;

use Domain\Shared\Actions\AttachImages;
use Domain\Shared\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Creates a product with its "Default" variant and that variant's active price, so no product is ever
 * without something to sell. A product sold in one form keeps "Default"; one sold in several renames
 * it and adds the others. The image is attached inside the transaction: if it can't be stored, no
 * product is left behind.
 */
class CreateProduct
{
	/**
	 * @param array{
	 *     category_id: int,
	 *     name: string,
	 *     description?: string|null,
	 *     is_active: bool,
	 *     image?: UploadedFile|null,
	 *     serves?: string|null,
	 *     amount: int
	 * } $data
	 */
	public static function execute(array $data): Product
	{
		return DB::transaction(function () use ($data): Product {
			$product = Product::create(Arr::only($data, ['category_id', 'name', 'description', 'is_active']));

			$variant = $product->variants()->create([
				'name'      => 'Default',
				'serves'    => $data['serves'] ?? null,
				'is_active' => true,
			]);

			$variant->prices()->create([
				'amount' => $data['amount'],
				'active' => true,
			]);

			if (isset($data['image'])) {
				AttachImages::replace($product, $data['image'], 'image');
			}

			return $product;
		});
	}
}
