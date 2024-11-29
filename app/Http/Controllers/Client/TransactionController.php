<?php

namespace App\Http\Controllers\Client;

use App\Enums\Order\StatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use YooKassa\Model\Notification\NotificationEventType;

class TransactionController extends Controller
{
    public function callbacks()
    {
        $source = file_get_contents('php://input');
        $requestBody = json_decode($source, true);

        try {
//            $notifyStatus = str_replace('payment.', '', $requestBody['event']);
//            $status =  isset(StatusEnum::values()[$notifyStatus]) ? isset(StatusEnum::values()[$notifyStatus]) : StatusEnum::CREATED;
            $transaction = Transaction::where('payment_uuid', $requestBody['object']['id'])->first();

            $transaction?->order->update([
                'status' => 2
            ]);

        } catch (\Exception $e) {
            Log::channel('custom')->info($e->getMessage());
        }

        return response('', Response::HTTP_OK);
    }
}
