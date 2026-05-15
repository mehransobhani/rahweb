<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkTicketAcceptRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'ticket_ids' => 'required|array|min:1',
            'ticket_ids.*' => 'required|integer|exists:tickets,id'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
