<?php

namespace App\Listeners;

use App\DTOs\TicketWebServiceDto;
use App\Events\TicketActionEvent;
use App\Services\TicketWebServiceLog\TicketWebServiceLogServiceInterface;
use App\Services\WebService\WebServiceServiceInterface;
use Illuminate\Contracts\Queue\ShouldQueue;

class TicketWebServiceListener implements ShouldQueue
{
    public function __construct(
        private WebServiceServiceInterface          $webService,
        private TicketWebServiceLogServiceInterface $ticketWebServiceLogService
    )
    {
    }

    public function handle(TicketActionEvent $event): void
    {
        $response = $this->webService->request();
        $dto = new TicketWebServiceDto($event->ticketId, $response["status"], $response["response"]);
        $this->ticketWebServiceLogService->create($dto);
    }
}
