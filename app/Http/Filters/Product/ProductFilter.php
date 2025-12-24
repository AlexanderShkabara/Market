<?php

namespace App\Http\Filters\Product;

use App\Http\Filters\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class ProductFilter extends AbstractFilter
{
    protected array $keys = [
        'id',
        'title',
        'article',
        'price_from',
        'price_to',
        'qty_from',
        'qty_to',
    ];

    protected function id(Builder $builder, $value)
    {
        $builder->where('id', 'like', "%$value%");
    }

    protected function title(Builder $builder, $value)
    {
        $builder->where('title', 'like', "%$value%");
    }

    protected function article(Builder $builder, $value)
    {
        $builder->where('article', 'like', "%$value%");
    }

    protected function qty(Builder $builder, $value)
    {
        $builder->where('qty', 'like', "%$value%");
    }

    protected function priceFrom(Builder $builder, $value)
    {
        $builder->where('price', '>=', $value);
    }

    protected function priceTo(Builder $builder, $value)
    {
        $builder->where('price', '<=', $value);
    }

    protected function qtyFrom(Builder $builder, $value)
    {
        $builder->where('qty', '>=', $value);
    }

    protected function qtyTo(Builder $builder, $value)
    {
        $builder->where('qty', '<=', $value);
    }


}

