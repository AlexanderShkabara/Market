<?php

namespace App\Http\Filters;

use App\Http\Filters\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class ProductGroupFilter extends AbstractFilter
{
    protected array $keys = [
        'id',
        'title',
        'created_from',
        'created_to',
    ];

    protected function id(Builder $builder, $value)
    {
        $builder->where('id', 'like', "%$value%");
    }

    protected function title(Builder $builder, $value)
    {
        $builder->where('title', 'like', "%$value%");
    }


    protected function createdFrom(Builder $builder, $value)
    {
        $builder->where('created_at', '>=', $value);
    }

    protected function createdTo(Builder $builder, $value)
    {
        $builder->where('created_at', '<=', $value);
    }


}

