<?php

namespace App\Service;

use Illuminate\Support\Facades\DB;

class OrderService
{
    public static function store()
    {
        try {
            DB::beginTransaction();
            foreach (auth()->user()->products as $product) {
                if ($product->cart->qty <= $product['qty']) {
                    $product->update([
                        'qty' => $product['qty'] - $product->cart->qty
                    ]);
                    $order = auth()->user()->orders()->create();
                    auth()->user()->carts()->update(['order_id' => $order->id]);
                    DB::commit();
                    return $order;
                }
            }

        } catch (\Exception $exception) {
            abort($exception->getCode() . $exception->getMessage());
            DB::rollBack();
        }

    }
}
