<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFilter, SoftDeletes;

//    protected $with = ['parent', 'children'];

//    protected $appends = ['parent_title'];


    //Relations



    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function paramProducts(): HasManyThrough
    {
        return $this->hasManyThrough(ParamProduct::class, Product::class,
            'category_id', 'product_id', 'id', 'id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Category::class, 'parent_id', 'id')
            ->without('parent');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'parent_id', 'id')
            ->without('children');
    }

//    public function children(): HasMany
//    {
//        return $this->hasMany(Category::class, 'parent_id', 'id')
//            ->without('parent');
//    }
//

    //Getters

    public function getParentTitleAttribute()
    {
        return $this->parent->title ?? '-------';
    }













//    public function products(): HasMany
//    {
//        return $this->hasMany(Product::class);
//    }
//
//    public function paramProducts(): HasManyThrough
//    {
//        return $this->hasManyThrough(ParamProduct::class, Product::class, 'category_id', 'product_id', 'id', 'id')
//            ->whereRelation('product', 'parent_id', '!=', null);
//    }
//


}
