<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Requests\Catalog\StoreCategoryRequest;
use Domain\Admin\Resources\Catalog\CategoryResource;
use Domain\Shared\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
	public function store(StoreCategoryRequest $request): JsonResponse
	{
		$category = Category::create($request->validated());

		return response()->json([
			'message' => 'Category created.',
			'data'    => CategoryResource::make($category),
		], 201);
	}
}
