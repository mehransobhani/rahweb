<?php

namespace App\Http\Controllers\Admin;

use App\DTOs\AcceptTicketDto;
use App\DTOs\BulkAcceptTicketDto;
use App\DTOs\RejectTicketDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BulkTicketAcceptRequest;
use App\Http\Requests\RejectTicketRequest;
use App\Http\Resources\TicketResource;
use App\Services\Ticket\TicketServiceInterface;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function __construct(
        private TicketServiceInterface $ticketService,
    )
    {
    }

    public function index()
    {
        return view('admin.ticket.index');
    }

    public function view($id)
    {
        $response = $this->ticketService->find($id);
        return TicketResource::make($response);
    }


    public function dataTable()
    {
        $response = $this->ticketService->adminDataTable();
        return TicketResource::collection($response);
    }

    public function accept($ticketId)
    {
        try {
            $user = Auth::user();
            $dto = new AcceptTicketDto($user, $ticketId);
            $this->ticketService->accept($dto);
            return response()->json(["message" => "با موفقیت تایید شد"]);
        } catch (\Exception $exception) {
            return response()->json(["message" => $exception->getMessage()] ,400);
        }
    }
   public function bulkAccept(BulkTicketAcceptRequest $request)
    {
        try {
            $user = Auth::user();
            $dto = new BulkAcceptTicketDto($user, $request->input('ticket_ids'));
            $this->ticketService->bulkAccept($dto);
            return response()->json(["message" => "با موفقیت تایید شد"]);
        } catch (\Exception $exception) {
            return response()->json(["message" => $exception->getMessage()] ,400);
        }
    }

    public function reject($ticketId, RejectTicketRequest $request)
    {
        try {
            $user = Auth::user();
            $dto = new RejectTicketDto($user, $ticketId, $request->input("reason"));
            $this->ticketService->reject($dto);
            return response()->json(["message" => "با موفقیت رد شد"]);
        } catch (\Exception $exception) {
            return response()->json(["message" => $exception->getMessage()],400);
        }
    }
}
