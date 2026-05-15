<?php

namespace App\Repositories\TicketWebServiceLog;

use App\Repositories\Base\BaseRepositoryInterface;

interface TicketWebServiceLogRepositoryInterface extends BaseRepositoryInterface
{
    public function getHasError();
}
