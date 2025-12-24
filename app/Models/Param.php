<?php

namespace App\Models;

use App\Enums\Param\ParamFilterTypeEnum;
use App\Enums\ParamTypeEnum;
use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Param extends Model
{

    use SoftDeletes, HasFilter;

    public function getFilterTypeTitleAttribute(): string
    {
        return ParamTypeEnum::map()[$this->filter_type];
    }























//    public function getFilterTypeTitleAttribute(): string
//    {
//        return  ParamTypeEnum::map()[$this->filter_type];
//    }
}
