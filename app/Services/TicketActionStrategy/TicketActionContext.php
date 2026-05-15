<?php

namespace App\Services\TicketActionStrategy;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Collection;

class TicketActionContext
{
    private Collection $strategies;

    public function __construct()
    {
        $this->strategies = collect();
    }

    public function addStrategy(TicketActionStrategyInterface $strategy): self
    {
        $this->strategies->push($strategy);
        return $this;
    }

    public function accept(Ticket $ticket, User $admin): Ticket
    {
        $strategy = $this->findStrategy($ticket, $admin);

        if (!$strategy) {
            throw new \Exception('شما دسترسی برای انجام این عملیات ندارید');
        }

        return $strategy->accept($ticket, $admin);
    }

    public function reject(Ticket $ticket, User $admin, string $reason): Ticket
    {
        $strategy = $this->findStrategy($ticket, $admin);

        if (!$strategy) {
            throw new \Exception('شما دسترسی برای انجام این عملیات ندارید');
        }

        return $strategy->reject($ticket, $admin, $reason);
    }

    private function findStrategy(Ticket $ticket, User $admin): ?TicketActionStrategyInterface
    {
        return $this->strategies->first(
            fn($strategy) => $strategy->canHandle($ticket, $admin)
        );
    }
}
