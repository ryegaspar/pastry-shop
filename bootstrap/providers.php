<?php

use App\Providers\AppServiceProvider;
use App\Providers\AreaServiceProvider;
use App\Providers\FortifyServiceProvider;

return [
    AppServiceProvider::class,
    // Before Fortify: FortifyServiceProvider calls the isAdmin() macro this provider defines.
    AreaServiceProvider::class,
    FortifyServiceProvider::class,
];
