<?php

namespace App\Http\Controllers\Client;

use App\DTOs\StoreTicketDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Resources\TicketResource;
use App\Services\Ticket\TicketServiceInterface;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function __construct(
        private TicketServiceInterface $ticketService
    )
    {
    }

    public function index()
    {
        return view('client.ticket.index');
    }

    public function dataTable()
    {
        $userId = Auth::id();
        $response = $this->ticketService->userDataTable($userId);
        return TicketResource::collection($response);
    }

    public function create()
    {
        return view('client.ticket.create');
    }
    public function view($id)
    {
        $response= $this->ticketService->find($id);
        $this->authorize('view', $response);
        return TicketResource::make($response);
    }

    public function store(StoreTicketRequest $request)
    {
        try {
        $dto = new StoreTicketDto(Auth::id(), ...$request->validated());
        $this->ticketService->store($dto);
        return redirect()->route('ticket.index');
        }
        catch (\Exception $exception)
        {
            return back()->withErrors(["result" => $exception->getMessage()]);
        }
    }
}
