<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Json\Catalog;

use App\Http\Controllers\Controller;
use Domain\Admin\Actions\Catalog\DeleteCategory;
use Domain\Admin\Queries\Catalog\CategoryIndexQuery;
use Domain\Admin\Requests\Catalog\StoreCategoryRequest;
use Domain\Admin\Requests\Catalog\UpdateCategoryRequest;
use Domain\Admin\Resources\Catalog\CategoryResource;
use Domain\Shared\Exceptions\ActionCannotExecuteException;
use Domain\Shared\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class CategoryController extends Controller
{
	public function index(CategoryIndexQuery $query, Request $request): AnonymousResourceCollection
	{
		return CategoryResource::collection($query->paginate($request->clamp('per_page', 1, 500, 50)));
	}

	public function store(StoreCategoryRequest $request): JsonResponse
	{
		$category = Category::create($request->validated());

		return response()->json([
			'message' => 'Category created.',
			'data'    => CategoryResource::make($category->loadCount('products')),
		], 201);
	}

	public function update(UpdateCategoryRequest $request, Category $category): JsonResponse
	{
		$category->update($request->validated());

		return response()->json([
			'message' => 'Category updated.',
			'data'    => CategoryResource::make($category->loadCount('products')),
		]);
	}

	public function destroy(Category $category): Response
	{
		try {
			DeleteCategory::execute($category);
		} catch (ActionCannotExecuteException) {
			abort(409, 'This category has products. Move or delete them first.');
		}

		return response()->noContent();
	}
}
