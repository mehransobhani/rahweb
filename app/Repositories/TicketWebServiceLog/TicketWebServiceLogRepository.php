<?php

namespace App\Repositories\TicketWebServiceLog;

use App\Models\TicketWebServiceLog;
use App\Repositories\Base\BaseRepository;

class TicketWebServiceLogRepository extends BaseRepository implements TicketWebServiceLogRepositoryInterface
{
    public function __construct(TicketWebServiceLog $model)
    {
        parent::__construct($model);
    }

    public function getHasError()
    {
        return $this->model::where("can_retry", true)->where("status_code", "<>", 200)->get();
    }
}
