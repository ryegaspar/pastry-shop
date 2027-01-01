<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public\Web;

use App\Http\Controllers\Controller;
use Domain\Public\Support\MenuSections;
use Inertia\Response;

class MenuController extends Controller
{
	public function __invoke(): Response
	{
		return inertia('Public/Menu', [
			'sections' => MenuSections::get(),
		]);
	}
}
