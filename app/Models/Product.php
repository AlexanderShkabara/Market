<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use App\Observers\ProductObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

#[ObservedBy(ProductObserver::class)]
class Product extends Model
{
    use HasFilter, SoftDeletes;
    protected $with = ['likedUsers'];
    protected $withCount = ['comments'];


    //Relations
    public function images(): HasMany
    {
        return $this->hasMany(Image::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Product::class, 'parent_id', 'id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'parent_id', 'id');

    }

    public function siblingProducts()
    {
        return $this->parent->children() ?? null;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function productGroup(): BelongsTo
    {
        return $this->belongsTo(ProductGroup::class);
    }

    public function params(): BelongsToMany
    {
        return $this->belongsToMany(Param::class)->withPivot('value');
    }

    public function paramProducts(): HasMany
    {
        return $this->hasMany(ParamProduct::class, 'product_id', 'id');
    }

    public function getGroupedParamsAttribute(): array
    {
        return $this->params->groupBy('title')->map(function ($param) {
            return [
              'title' =>   $param->first()->title,
              'label' =>   $param->first()->label,
              'values' =>   $param->pluck('pivot.value')->toArray(),
            ];
        })->values()->toArray();
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class)
//            ->where('user_id', auth()->user()->id)
            ->whereNull('order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function likedUsers()
    {
        return $this->belongsToMany(User::class, 'liked_products', 'product_id', 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'product_id', 'id', );
    }



        //Getters

    public function getCategoryTitleAttribute()
    {
        return $this->category->title;
    }

    public function getProductGroupTitleAttribute()
    {
        return $this->productGroup->title;
    }

    public function getHasChildrenAttribute(): bool
    {
        return $this->children->contains('parent_id', $this->id);
    }

    public function getHasChildrenIndexAttribute(): bool
    {
        return $this->children->contains('parent_id', $this->id);
    }

    public function getHasParamsAttribute(): bool
    {
        return $this->params->count() > 0;
    }

    public function getPreviewImageUrlAttribute()
    {
        return $this->images->first()->url ?? null;
    }

    public function getGroupProductsAttribute(): Collection
    {
        return $this->productGroup->products()
            ->whereNot('id', $this->id)
            ->distinct('parent_id')
            ->inRandomOrder()
            ->limit(4)
            ->get();
    }

    public function getCategoryProductsAttribute(): Collection
    {
        return $this->category->products()
            ->whereNot('id', $this->id)
            ->distinct('parent_id')
            ->inRandomOrder()
            ->limit(4)
            ->get();
    }
    public function getDateAttribute() {
        return $this->created_at->diffForHumans();
    }


    //Scopes

    public function scopeByCategories(Builder $builder, Collection $categoryChildren): Builder
    {
        return $builder->whereIn('category_id', $categoryChildren->pluck('id'))
            ->whereNotNull('parent_id')
            ->with(['cart', 'images', 'params', 'children']);
    }



//    public function images(): HasMany
//    {
//        return $this->hasMany(Image::class);
//    }
//
//    public function parent(): BelongsTo
//    {
//        return $this->belongsTo(Product::class, 'parent_id', 'id');
//    }
//
//    public function siblingProducts(): HasMany
//    {
//        return  $this->parent->children();
//    }
//
//    public function productGroup(): BelongsTo
//    {
//        return  $this->belongsTo(ProductGroup::class);
//    }
//
//    public function getGroupProductsAttribute(): Collection
//    {
//        return $this->productGroup->products()->whereNot('parent_id', $this->parent_id)->distinct('parent_id')->get();
//    }
//
//    public function params(): BelongsToMany
//    {
//        return $this->belongsToMany(Param::class)->withPivot('value');
//    }
//
//    public function category(): BelongsTo
//    {
//        return $this->belongsTo(Category::class);
//    }
//
//    public function children(): HasMany
//    {
//        return $this->hasMany(Product::class, 'parent_id', 'id');
//    }
//
//    public function getPreviewImageUrlAttribute(): null|string
//    {
//        return $this->images->first()->url ?? null;
//    }
//
//    public function scopeByCategories(Builder $builder, Collection $categoryChildren): Builder
//    {
//        return $builder->whereIn('category_id', $categoryChildren->pluck('id'))
//            ->whereNotNull('parent_id')
//            ->with(['cart', 'images', 'params', 'children']);
//    }
//
//    public function paramProducts(): HasMany
//    {
//        return $this->hasMany(ParamProduct::class, 'product_id', 'id');
//    }
//
//    public function getHasChildrenAttribute(): bool
//    {
//        return $this->children->contains('id', $this->id);
//    }
//
//    public function getGroupedParamsAttribute(): array
//    {
//        return $this->params->groupBy('title')->map(function ($param) {
//            return [
//                'title' => $param->first()->title,
//                'label' => $param->first()->label,
//                'values' => $param->pluck('pivot.value')->toArray()
//            ];
//        })->values()->toArray();
//    }
//
//    public function cart(): HasOne
//    {
//        return $this->hasOne(Cart::class)->where('user_id', auth()->user()->id)
//            ->whereNull('order_id');
//    }

}
