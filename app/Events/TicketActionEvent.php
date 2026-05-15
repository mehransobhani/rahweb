<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;

class TicketActionEvent
{
    use Dispatchable;

    public function __construct(public int $ticketId)
    {
    }
}
