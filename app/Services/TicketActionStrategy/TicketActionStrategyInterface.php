<?php

namespace App\Services\TicketActionStrategy;
use App\Models\Ticket;
use App\Models\User;

interface TicketActionStrategyInterface
{
    public function accept(Ticket $ticket, User $admin): Ticket;
    public function reject(Ticket $ticket, User $admin, string $reason): Ticket;
    public function canHandle(Ticket $ticket, User $admin): bool;
}
