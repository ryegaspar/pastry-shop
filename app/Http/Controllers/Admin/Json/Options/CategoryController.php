<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Options;

use App\Http\Controllers\Controller;
use Domain\Shared\Models\Category;
use Illuminate\Http\JsonResponse;

/**
 * Every category, for a form's select. Inactive ones are included, so a product can be filed under a
 * category before it goes live.
 */
class CategoryController extends Controller
{
	public function __invoke(): JsonResponse
	{
		return response()->json([
			'data' => Category::query()->orderBy('name')->get(['id', 'name']),
		]);
	}
}
