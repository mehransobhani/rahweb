<?php

namespace App\Providers;

use App\Repositories\Ticket\TicketRepository;
use App\Repositories\Ticket\TicketRepositoryInterface;
use App\Repositories\TicketWebServiceLog\TicketWebServiceLogRepository;
use App\Repositories\TicketWebServiceLog\TicketWebServiceLogRepositoryInterface;
use App\Repositories\User\UserRepository;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider  extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(TicketRepositoryInterface::class, TicketRepository::class);
        $this->app->bind(TicketWebServiceLogRepositoryInterface::class, TicketWebServiceLogRepository::class);
    }
    public function boot(): void
    {
        //
    }
}
