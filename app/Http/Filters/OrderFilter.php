<?php

namespace App\Http\Filters;

use App\Http\Filters\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class OrderFilter extends AbstractFilter
{
    protected array $keys = [
        'id',
        'user_name',
        'status',
        'created_from',
        'created_to',
    ];

    protected function id(Builder $builder, $value)
    {
        $builder->where('id', 'like', "%$value%");
    }

    protected function userName(Builder $builder, $value)
    {
        $builder->whereHas('user', function ($query) use ($value) {
            $query->where('name', 'like', "%$value%");
        });
    }

    protected function status(Builder $builder, $value)
    {
        $builder->where('status',  $value);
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

