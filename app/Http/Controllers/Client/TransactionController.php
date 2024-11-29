<?php

namespace App\Http\Controllers\Client;

use App\Enums\Order\StatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Response;
use YooKassa\Model\Notification\NotificationEventType;

class TransactionController extends Controller
{
    public function callbacks()
    {
        $source = file_get_contents('php://input');
        $requestBody = json_decode($source, true);

        try {
            $notifyStatus = str_replace('payment.', '', $requestBody['event']);
            $status =  isset(StatusEnum::combine()[$notifyStatus]) ?  StatusEnum::combine()[$notifyStatus] : StatusEnum::CREATED->value;
            $transaction = Transaction::where('payment_uuid', $requestBody['object']['id'])->first();
            $transaction?->order->update([
                'status' => $status
            ]);

        } catch (\Exception $e) {

        }

        return response('', Response::HTTP_OK);
    }
}
