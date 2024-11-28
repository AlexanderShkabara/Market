<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Transaction\StoreTransactionRequest;
use App\Models\Transaction;
use App\Models\User;
use App\Services\YooKassa;

class TransactionController extends Controller
{
    public function store(StoreTransactionRequest $request)
    {
        $data = $request->validated();
        $price = auth()->user()->carts_total_price;

        $client = new YooKassa();
        $courses = implode('-', [1, 2]);
        $result = $client->createPayment($price, $courses);
        Transaction::create([
            'user_id' => auth()->id(),
            'price' => $price,
            'transaction_price' => $result->amount->value,
            'courses' => $courses,
            'payment_uuid' => $result->id
        ]);

//        return redirect()->away($result->confirmation->confirmation_url);
        return response('', 409)
            ->header('X-Inertia-Location', $result->confirmation->confirmation_url);
    }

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
                $transaction->update([
                    'status' => $status,
                    'response' => $source
                ]);

                if ($status === Transaction::STATUS_SUCCESS) {
                    $user = User::find($transaction->user_id);

                    $courses = explode('-', $transaction->courses);
                    $user->courses()->syncWithoutDetaching($courses);
                }
            }
        } catch (\Exception $exception) {
            ErrorCatch::create([
                'message' => $exception->getMessage()
            ]);
        }

    }
}



