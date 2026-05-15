<?php

use App\Providers\AppServiceProvider;
use App\Providers\RepositoryServiceProvider;
use App\Providers\ServiceLayerServiceProvider;
use App\Providers\TicketServiceProvider;

return [
    AppServiceProvider::class,
    RepositoryServiceProvider::class,
    ServiceLayerServiceProvider::class,
    TicketServiceProvider::class
];
