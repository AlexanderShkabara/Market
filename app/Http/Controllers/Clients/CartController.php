<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\Cart\StoreRequest;
use App\Http\Requests\Clients\Cart\UpdateRequest;
use App\Http\Resources\CartWithProductResource;
use App\Models\Cart;
use App\Service\CartService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class CartController extends Controller
{

    public const COOKIE_NAME = 'cartItems';
    public const COOKIE_EXPIRED = 500000;


    public function index()
    {
        $carts = CartWithProductResource::collection(auth()->user()->carts)->resolve();
        return inertia('Clients/Cart/Index',compact('carts'));
    }

    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        if (Auth::check()) {
            $cart = auth()->user()->carts()->create($data);
            return CartWithProductResource::make($cart)->resolve();
        }
        $cartItems = [
            'product_id' => $data['product_id'],
            'qty' => 1
        ];
        Cookie::queue(self::COOKIE_NAME,json_encode($cartItems), self::COOKIE_EXPIRED);
         return json_decode( Cookie::get(self::COOKIE_NAME), true);
    }

    public function update(Cart $cart, UpdateRequest $request)
    {
        $data = $request->validated();
        $cart = CartService::update($cart, $data);
        return CartWithProductResource::make($cart)->resolve();
    }


    public function destroy(Cart $cart)
    {
        $cart->delete();
        return response()->json([
            'message' => 'deleted'
        ], Response::HTTP_OK);
    }
}
