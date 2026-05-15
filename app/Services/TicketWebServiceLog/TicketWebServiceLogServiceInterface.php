<?php

namespace App\Services\TicketWebServiceLog;

use App\DTOs\TicketWebServiceDto;
use App\Models\TicketWebServiceLog;

interface TicketWebServiceLogServiceInterface
{
    public function create(TicketWebServiceDto $dto);
    public function find($id);
    public function update(TicketWebServiceLog $model , $array);

    public function getHasError();

}
