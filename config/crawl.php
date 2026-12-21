<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Crawl policy
|--------------------------------------------------------------------------
|
| Whether search engines may crawl and index the public area. Two switches,
| both needed:
|
| - `enabled` (CRAWL_ENABLED): set only on the live production server, so a
|   copy of the app on staging or a demo stays blocked whatever else is true.
| - `file`: its presence is the switch, written by `crawl:allow` and removed
|   by `crawl:block`. A fresh install, or a wiped storage/, starts blocked.
|
| The admin area is always refused, whatever these say.
|
*/

return [
	'enabled' => (bool)env('CRAWL_ENABLED', false),
	'file'    => storage_path('framework/crawl-allowed'),
];
