<?php

namespace App\Console\Commands;

use App\DTOs\TicketWebServiceDto;
use App\Services\TicketWebServiceLog\TicketWebServiceLogServiceInterface;
use App\Services\WebService\WebServiceServiceInterface;
use Illuminate\Console\Command;

class TicketWebServiceCommand extends Command
{
    protected $signature = 'ticket:web-service';

    protected $description = 'Command description';

    public function handle
    (
        WebServiceServiceInterface          $webService,
        TicketWebServiceLogServiceInterface $ticketWebServiceLogService
    ): void
    {
        $hasErrors = $ticketWebServiceLogService->getHasError();
        foreach ($hasErrors as $error) {
            $response = $webService->request();
            $ticketWebServiceLogService->update($error ,["can_retry"=>false]);
            $dto = new TicketWebServiceDto($error->ticket_id, $response["status"], $response["response"]);
            $ticketWebServiceLogService->create($dto);
        }
    }
}
