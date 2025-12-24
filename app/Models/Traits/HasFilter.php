<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasFilter
{
    public function scopeFilter(Builder $builder, $data): Builder
    {
        $className = 'App\\Http\\Filters\\' . class_basename($this) . 'Filter';
        return (new $className())->apply($builder, $data);
    }

    public function scopeFilters(Builder $builder, $data): Builder
    {
        $className = 'App\\Http\\Filters\\Product\\' . class_basename($this) . 'Filter';
        return (new $className())->apply($builder, $data);
    }
}
