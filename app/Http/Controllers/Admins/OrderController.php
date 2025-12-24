<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admins\Order\IndexRequest;
use App\Http\Resources\OrderListResource;
use App\Http\Resources\OrderResource;
use App\Http\Resources\OrderShowResource;
use App\Models\Order;
use Illuminate\Http\Response;


class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request)
    {
        $data = $request->validated();
        $orders = Order::filter($data)
            ->orderByDesc('created_at')->get();
        $orders = OrderListResource::collection($orders)->resolve();
        if ($request->wantsJson()) {
            return $orders;
        }
        return inertia('Admins/Order/Index', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order = OrderShowResource::make($order)->resolve();
        return inertia('Admins/Order/Show', compact('order'));
    }

}
