<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public\Web;

use App\Http\Controllers\Controller;
use Inertia\Response;

class ContactController extends Controller
{
	public function __invoke(): Response
	{
		return inertia('Public/Contact');
	}
}
