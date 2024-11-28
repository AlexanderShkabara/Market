<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\Order\StoreRequest;
use App\Http\Requests\Client\Transaction\StoreTransactionRequest;
use App\Http\Resources\Order\OrderWithCartResource;
use App\Models\Order;
use App\Models\Transaction;
use App\Services\OrderService;
use App\Services\YooKassa;

class OrderController extends Controller
{
    public function store(StoreRequest $request)
    {
        $order = OrderService::store();
        return redirect()->route('client.orders.transactions.create', $order->id);
    }

    public function createTransaction(Order $order)
    {
        $order = OrderWithCartResource::make($order)->resolve();
        return inertia('Client/Order/CreateTransaction', compact('order'));
    }

    public function storeTransaction(Order $order)
    {
        $price = auth()->user()->carts_total_price;

        $client = new YooKassa();
        $courses = implode('-', [1, 2]);
        $result = $client->createPayment($price, $courses);
        Transaction::create([
            'user_id' => auth()->id(),
            'order_id' => $order->id,
            'price' => $price,
            'transaction_price' => $result->amount->value,
            'payment_uuid' => $result->id
        ]);

//        return redirect()->away($result->confirmation->confirmation_url);
        return response('', 409)
            ->header('X-Inertia-Location', $result->confirmation->confirmation_url);
    }
}
