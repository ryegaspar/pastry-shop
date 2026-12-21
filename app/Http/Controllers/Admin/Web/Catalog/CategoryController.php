<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Web\Catalog;

use App\Http\Controllers\Controller;
use Inertia\Response;

class CategoryController extends Controller
{
	public function __invoke(): Response
	{
		return inertia('Admin/Catalog/Categories');
	}
}
