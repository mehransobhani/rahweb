<?php

namespace App\Services\TicketActionStrategy;

use App\Enums\TicketStatusEnum;
use App\Events\TicketActionEvent;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketStatusNotification;
use App\Repositories\Ticket\TicketRepositoryInterface;

class AdminLevel2ActionStrategy implements TicketActionStrategyInterface
{
    public function __construct(private TicketRepositoryInterface $ticketRepository)
    {
    }

    public function accept(Ticket $ticket, User $admin): Ticket
    {
        if ($ticket->status !== TicketStatusEnum::ACCEPT_ADMIN_1) {
            throw new \Exception('این تیکت در وضعیت مناسبی برای تایید نیست');
        }

        $this->ticketRepository->update($ticket, [
            'status' => TicketStatusEnum::ACCEPT_ADMIN_2,
        ]);
        $ticket->user->notify(new TicketStatusNotification($ticket->title, TicketStatusEnum::ACCEPT_ADMIN_2->getLabel()));
        event(new TicketActionEvent($ticket->id));
        return $ticket;
    }

    public function reject(Ticket $ticket, User $admin, string $reason): Ticket
    {
        if ($ticket->status !== TicketStatusEnum::ACCEPT_ADMIN_1) {
            throw new \Exception('این تیکت در وضعیت مناسبی برای رد نیست');
        }

        $this->ticketRepository->update($ticket, [
            'status' => TicketStatusEnum::REJECT_ADMIN_2,
            'reason' => $reason,
        ]);

        $ticket->user->notify(new TicketStatusNotification($ticket->title, TicketStatusEnum::REJECT_ADMIN_2->getLabel()));
        return $ticket;
    }

    public function canHandle(Ticket $ticket, User $admin): bool
    {
        return $admin->isAdmin2() && $ticket->status === TicketStatusEnum::ACCEPT_ADMIN_1;
    }
}
