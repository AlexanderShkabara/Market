<?php

namespace App\Http\Filters;

use App\Http\Filters\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class CategoryFilter extends AbstractFilter
{
    protected array $keys = [
        'id',
        'title',
        'parent',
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
    protected function parent(Builder $builder, $value)
    {
        $builder->whereHas('parent', function ($parent) use ($value) {
            return $parent->where('title', 'like', "%$value%");
        });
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

