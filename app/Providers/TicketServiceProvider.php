<?php

namespace App\Providers;

use App\Services\TicketActionStrategy\AdminLevel1ActionStrategy;
use App\Services\TicketActionStrategy\AdminLevel2ActionStrategy;
use App\Services\TicketActionStrategy\TicketActionContext;
use Illuminate\Support\ServiceProvider;

class TicketServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(TicketActionContext::class, function ($app) {
            $context = new TicketActionContext();

            $context->addStrategy($app->make(AdminLevel1ActionStrategy::class));
            $context->addStrategy($app->make(AdminLevel2ActionStrategy::class));

            return $context;
        });
    }
}
