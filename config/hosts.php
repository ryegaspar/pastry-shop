<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Area hosts
|--------------------------------------------------------------------------
|
| Every area lives on its own host. The public area answers on `base_url`, the
| admin on `<admin_subdomain>.<base_url>`, unless `admin_host` names a whole
| host of its own (e.g. a separate domain for a demo admin). Read them through
| baseUrl() and adminUrl() in app/helpers.php, never directly, so every host
| check agrees.
|
*/

return [
	'base_url'        => env('APP_BASEURL', ''),
	'admin_subdomain' => env('APP_ADMIN_SUBDOMAIN', 'admin'),
	'admin_host'      => env('APP_ADMIN_HOST'),
];
