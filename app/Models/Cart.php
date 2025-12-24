<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $table = 'product_user_carts';

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function getProductTitleAttribute(): string
    {
        return $this->product->title;
    }

    public function getProductPriceAttribute(): float
    {
        return $this->product->price;
    }

    public function getProductImageUrlAttribute()
    {
        return $this->product->preview_image_url ?? '';
    }

    public function getTotalSumAttribute(): float
    {
        return $this->qty * $this->product->price;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getALLTotalSumAttribute(): float
    {
        return $this->user->carts->sum('total_sum');
    }
























//    public function product(): BelongsTo
//    {
//        return $this->belongsTo(Product::class, 'product_id', 'id');
//    }
//
//    public function getProductTitleAttribute(): string
//    {
//        return $this->product->title;
//    }
//
//    public function getTotalSumAttribute(): float
//    {
//        return $this->qty * $this->product->price;
//    }
//
//    public function getProductImageUrlAttribute(): string
//    {
//        return $this->product->preview_image_url ?? '';
//    }

}
