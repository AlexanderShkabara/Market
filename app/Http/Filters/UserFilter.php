<?php

namespace App\Http\Filters;

use App\Http\Filters\AbstractFilter;
use Illuminate\Database\Eloquent\Builder;

class UserFilter extends AbstractFilter
{
    protected array $keys = [
        'id',
        'name',
        'role_id',
        'created_from',
        'created_to',
    ];

    protected function id(Builder $builder, $value)
    {
        $builder->where('id', 'like', "%$value%");
    }

    protected function name(Builder $builder, $value)
    {
        $builder->where('name', 'like', "%$value%");
    }


    public function roleId(Builder $builder, $value)
    {
        $builder->whereHas('roles', function ($builder) use ($value) {
            $builder->where('role_id', $value);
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

