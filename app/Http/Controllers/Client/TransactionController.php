<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function confirmation()
    {
        return redirect()->route('client.categories.index');
    }

    public function callback()
    {
        try {
            $source = file_get_contents('php://input');
            $requestBody = json_decode($source, true);

            $transaction = Transaction::where('payment_uuid', $requestBody['object']['id'])->first();

            if ($transaction) {
                $transactionMap = array_flip(Transaction::getStatuses());
                $status = isset($transactionMap[$requestBody['object']['status']])
                    ? $transactionMap[$requestBody['object']['status']] : 4;
                $transaction->order()->update([
                    'status' => $status,
                ]);
            }
        } catch (\Exception $exception) {

        }

    }
}



