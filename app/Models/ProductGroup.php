<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductGroup extends Model


{
    use HasFilter, SoftDeletes;

    protected $table = 'product_groups';


    public function products(): HasMany
    {
        return  $this->hasMany(Product::class)->whereNotNull('parent_id');
    }


    public function getHasProductsAttribute(): bool
    {
        return $this->products->count() > 0;
    }



















}
