<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectTicketRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            "reason" => "required",
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
