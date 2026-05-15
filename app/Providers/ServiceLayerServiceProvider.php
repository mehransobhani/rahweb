<?php

namespace App\Providers;

use App\Services\Auth\AuthService;
use App\Services\Auth\AuthServiceInterface;
use App\Services\Ticket\TicketService;
use App\Services\Ticket\TicketServiceInterface;
use App\Services\TicketWebServiceLog\TicketWebServiceLogService;
use App\Services\TicketWebServiceLog\TicketWebServiceLogServiceInterface;
use App\Services\Uploader\UploaderService;
use App\Services\Uploader\UploaderServiceInterface;
use App\Services\WebService\WebServiceService;
use App\Services\WebService\WebServiceServiceInterface;
use Illuminate\Support\ServiceProvider;

class ServiceLayerServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(TicketServiceInterface::class, TicketService::class);
        $this->app->bind(UploaderServiceInterface::class, UploaderService::class);
        $this->app->bind(WebServiceServiceInterface::class, WebServiceService::class);
        $this->app->bind(TicketWebServiceLogServiceInterface::class, TicketWebServiceLogService::class);

    }
    public function boot(): void
    {
        //
    }
}
