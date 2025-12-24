<?php

namespace App\Service;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use App\Models\Cart;


class CartService
{
    private ?array $cashedCartItems = null;

    protected const COOKIE_NAME = 'cartItems';
    protected const COOKIE_LIFETIME = 60 * 24 * 365;



    public static function store(array $data)
    {
        if (Auth::check()) {
            return CartService::storeByUser($data);
        }
        return CartService::storeByGuest();

    }

    public static function update(Cart $cart, array $data): Cart
    {
        $cart->update($data);
        return $cart->fresh();
    }

    private static function storeByUser(array $data): Cart
    {
        return auth()->user()->carts()->create($data);
    }

    private static function storeByGuest()
    {

    }

}
