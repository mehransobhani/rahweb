<?php

namespace App\Repositories\Ticket;

use App\Repositories\Base\BaseRepositoryInterface;

interface TicketRepositoryInterface extends BaseRepositoryInterface
{
    public function userDataTable($userId);
    public function adminDataTable();
}
