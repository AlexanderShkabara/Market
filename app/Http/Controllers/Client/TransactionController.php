<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ErrorCatch;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class TransactionController extends Controller
{
    public function callbacks()
    {
        try {
            $source = file_get_contents('php://input');
            $requestBody = json_decode($source, true);

            $transaction = Transaction::where('payment_uuid', $requestBody['object']['id'])->first();

            if ($transaction) {
                $status = isset($transactionMap[$requestBody['object']['status']])
                    ? $transactionMap[$requestBody['object']['status']] : 4;
                $transaction->order->update([
                    'status' => $status,
                ]);
            }
        } catch (\Exception $exception) {

        }
    }
}
