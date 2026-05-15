<?php

namespace App\DTOs;

use App\Models\User;

class RejectTicketDto
{
    public function __construct(
        public User   $admin,
        public int    $ticketId,
        public string $reason,
    )
    {
    }
}
