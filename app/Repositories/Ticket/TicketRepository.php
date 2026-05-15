<?php

namespace App\Repositories\Ticket;

use App\Models\Ticket;
use App\Repositories\Base\BaseRepository;
use Illuminate\Database\Eloquent\Model;

class TicketRepository extends BaseRepository implements TicketRepositoryInterface
{
    public function __construct(Ticket $model)
    {
        parent::__construct($model);
    }
    public function userDataTable($userId)
    {
        return $this->model::where('user_id', $userId)->latest()->paginate(12);
    }

    public function adminDataTable()
    {
        return $this->model::latest()->paginate(12);
    }
}
