<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class WebServiceController extends Controller
{
    public function index()
    {
        $responses = [["status" => 200, "message" => "success"], ["status" => 500, "message" => "server error"]];
        $response = $responses[array_rand($responses)];
        return response()->json(["response" => $response["message"] , "status"=>$response["status"]], $response["status"]);
    }
}
