<?php

namespace App\Services\Ticket;

use App\DTOs\AcceptTicketDto;
use App\DTOs\BulkAcceptTicketDto;
use App\DTOs\RejectTicketDto;
use App\DTOs\StoreTicketDto;
use App\Repositories\Ticket\TicketRepositoryInterface;
use App\Services\TicketActionStrategy\TicketActionContext;
use App\Services\Uploader\UploaderService;
use Illuminate\Support\Facades\DB;

class TicketService implements TicketServiceInterface
{
    public function __construct
    (
        private TicketRepositoryInterface $ticketRepository,
        private UploaderService           $uploaderService,
        private TicketActionContext       $ticketActionContext,
    )
    {
    }

    public function userDataTable($userId)
    {
        return $this->ticketRepository->userDataTable($userId);
    }

    public function adminDataTable()
    {
        return $this->ticketRepository->adminDataTable();
    }

    public function store(StoreTicketDto $dto)
    {
        $file = $this->uploaderService->upload($dto->file, "ticket");
        $this->ticketRepository->create([
            "user_id" => $dto->user_id,
            "file" => $file,
            "title" => $dto->title,
            "description" => $dto->description,

        ]);
    }

    public function find($id)
    {
        return $this->ticketRepository->find($id);
    }

    public function reject(RejectTicketDto $dto)
    {
        $ticket = $this->ticketRepository->findOrFail($dto->ticketId);
        return $this->ticketActionContext->reject($ticket, $dto->admin, $dto->reason);
    }

    public function accept(AcceptTicketDto $dto)
    {
        $ticket = $this->ticketRepository->findOrFail($dto->ticketId);
        return $this->ticketActionContext->accept($ticket, $dto->admin);
    }

    public function bulkAccept(BulkAcceptTicketDto $dto)
    {
        DB::transaction(function () use ($dto) {

            foreach ($dto->ticketIds as $ticketId) {
                try {
                    $acceptDto = new \App\DTOs\AcceptTicketDto($dto->admin, $ticketId);
                    $this->accept($acceptDto);

                } catch (\Exception $e) {
                    throw new \Exception('بعضی از تیکت ها امکان تایید توسط شمارو ندارن');
                }
            }
        });
        return true;
    }
}
