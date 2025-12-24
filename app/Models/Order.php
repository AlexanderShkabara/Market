<?php

namespace App\Models;

use App\Enums\Order\OrderStatusEnum;
use App\Enums\ParamTypeEnum;
use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{

    use HasFilter, SoftDeletes;

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusTitleAttribute(): string
    {
        return OrderStatusEnum::map()[$this->status];
    }

    public function getTotalSumAttribute(): int
    {
        return $this->carts->sum('total_sum');
    }

















//    public function carts(): HasMany
//    {
//        return $this->hasMany(Cart::class);
//    }
//
//    public function getTotalSumAttribute(): int
//    {
//        return $this->carts->sum('total_sum');
//    }
//
//    public function transaction(): HasMany
//    {
//        return $this->hasMany(Transaction::class);
//    }
}
