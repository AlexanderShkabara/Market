<?php

namespace App\Models;

use App\Enums\ParamTypeEnum;
use App\Enums\Profile\ProfileGenderEnum;
use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFilter, SoftDeletes;
    protected $casts = ['birthday_at' => 'date'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedBirthdayAtAttribute()
    {
        return $this->birthday_at ? $this->birthday_at->format('d.m.y') : null;
    }

}
