<?php

namespace App\DTOs;

class TicketWebServiceDto
{
    public function __construct(
        public int    $ticketId,
        public int    $status_code,
        public string $response,
    )
    {
    }
}
