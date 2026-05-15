<?php

namespace App\DTOs;

use App\Models\User;

class AcceptTicketDto
{
    public function __construct(
        public User $admin,
        public int  $ticketId,
    )
    {
    }
}
