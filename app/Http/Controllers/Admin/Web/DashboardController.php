<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use Inertia\Response;

class DashboardController extends Controller
{
	public function __invoke(): Response
	{
		return inertia('Admin/Dashboard');
	}
}
