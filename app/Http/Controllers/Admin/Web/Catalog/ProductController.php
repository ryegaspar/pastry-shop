<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Web\Catalog;

use App\Http\Controllers\Controller;
use Inertia\Response;

class ProductController extends Controller
{
	public function index(): Response
	{
		return inertia('Admin/Catalog/Products');
	}
}
