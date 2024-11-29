<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function callbacks()
    {
        $source = file_get_contents('php://input');
        $requestBody = json_decode($source, true);
        Log::channel('custom')->info($requestBody);
    }
}
