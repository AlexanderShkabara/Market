<?php

namespace App\Http\Controllers\Clients;

use App\Components\Yookassa;
use App\Http\Controllers\Controller;

use App\Http\Requests\Clients\Cart\StoreRequest;
use App\Http\Requests\Clients\Cart\UpdateRequest;
use App\Http\Resources\CartResource;
use App\Http\Resources\CartWithProductResource;
use App\Http\Resources\OrderResource;
use App\Models\Cart;
use App\Models\Order;
use App\Service\CartService;
use App\Service\OrderService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store()
    {
        $order = OrderService::store();
        if (isset($order)) {
            return redirect()->route('clients.orders.transactions.create', $order->id);
        }
        return redirect()->route('clients.few');
    }

    public function few()
    {
        return inertia('Clients/Order/Few');
    }

    public function createTransaction(Order $order)
    {
        $order = OrderResource::make($order)->resolve();
        return inertia('Clients/Order/CreateTransaction', compact('order'));
    }

    public function storeTransaction(Order $order)
    {
        try {
            DB::beginTransaction();
            $payment = Yookassa::make()->storePayment($order);
            $order->transaction()->create([
                'amount' => $order->total_sum,
                'youkassa_amount' => $payment->amount->value,
                'payment_uuid' => $payment->id,
            ]);
            DB::commit();
        } catch (\Exception $exception) {
            dd($exception->getMessage());
            abort($exception->getCode() . $exception->getMessage());
            DB::rollBack();
        }

        return response('', Response::HTTP_CONFLICT)
            ->header('X-Inertia-Location', $payment->confirmation->confirmation_url);
    }
}

