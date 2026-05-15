<?php

namespace App\Services\WebService;

use Illuminate\Support\Facades\Http;

class WebServiceService implements WebServiceServiceInterface
{
    public function request()
    {
        return Http::get("http://localhost:8000/web-service")->json();
    }
}
