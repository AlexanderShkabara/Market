<?php

namespace App\Http\Filters;

use App\Http\Filters\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class ParamFilter extends AbstractFilter
{
    protected array $keys = [
        'id',
        'title',
        'filter_type',
        'filter_type_title',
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

    protected function filterType(Builder $builder, $value)
    {
        $builder->where('filter_type', $value);
    }

    protected function filterTypeTitle(Builder $builder, $value)
    {
        $builder->where('filter_type_title', 'like', "%$value%");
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

