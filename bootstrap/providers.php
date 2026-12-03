<?php

use App\Providers\AppServiceProvider;
use App\Providers\EmployerServiceProvider;
use App\Providers\Filament\AdminPanelProvider;
use App\Providers\FortifyServiceProvider;

return [
    AppServiceProvider::class,
    AdminPanelProvider::class,
    FortifyServiceProvider::class,
    EmployerServiceProvider::class,
];
