<?php

namespace App\Services\Ticket;

use App\DTOs\AcceptTicketDto;
use App\DTOs\BulkAcceptTicketDto;
use App\DTOs\RejectTicketDto;
use App\DTOs\StoreTicketDto;
use App\Models\User;

interface TicketServiceInterface
{
    public function userDataTable($userId);

    public function adminDataTable();

    public function find($id);


    public function reject(RejectTicketDto $dto);

    public function accept(AcceptTicketDto $dto);

    public function bulkAccept(BulkAcceptTicketDto $dto);

    public function store(StoreTicketDto $dto);
}
