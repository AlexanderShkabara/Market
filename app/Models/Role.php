<?php

namespace App\Models;

use App\Models\Traits\HasFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFilter, SoftDeletes;

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }
}
