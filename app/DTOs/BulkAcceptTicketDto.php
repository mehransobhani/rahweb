<?php

namespace App\DTOs;

use App\Models\User;

class BulkAcceptTicketDto
{
    public function __construct(
        public User $admin,
        public array $ticketIds,
    )
    {
    }
}
