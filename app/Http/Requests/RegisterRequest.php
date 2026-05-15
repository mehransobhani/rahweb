<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            "mobile" => ["required", "regex:/^09\d{9}$/"],
            "name" => ["required"],
            "password" => ["required" , "confirmed"],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
