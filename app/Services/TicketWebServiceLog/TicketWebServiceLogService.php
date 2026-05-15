<?php

namespace App\Services\TicketWebServiceLog;

use App\DTOs\TicketWebServiceDto;
use App\Models\TicketWebServiceLog;
use App\Repositories\TicketWebServiceLog\TicketWebServiceLogRepositoryInterface;

class TicketWebServiceLogService implements TicketWebServiceLogServiceInterface
{
    public function __construct
    (
        private TicketWebServiceLogRepositoryInterface $ticketWebServiceLogRepository
    )
    {
    }

    public function create(TicketWebServiceDto $dto)
    {
        return $this->ticketWebServiceLogRepository->create([
            'ticket_id' => $dto->ticketId,
            'status_code' => $dto->status_code,
            'response' => $dto->response,
        ]);
    }

    public function getHasError()
    {
        return $this->ticketWebServiceLogRepository->getHasError();
    }

    public function find($id)
    {
        return $this->ticketWebServiceLogRepository->find($id);
    }

    public function update(TicketWebServiceLog $model, $array)
    {
        return $this->ticketWebServiceLogRepository->update($model, $array);
    }
}
