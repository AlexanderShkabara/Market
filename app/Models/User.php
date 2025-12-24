<?php

namespace App\Models;

use App\Enums\RoleEnum;
use App\Models\Traits\HasFilter;
use App\Observers\UserObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[ObservedBy(UserObserver::class)]
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasFilter;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $appends = ['is_admin'];




    //Relations
    public function roles(): BelongsToMany
    {
        return  $this->belongsToMany(Role::class);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'user_id', 'id')->whereNull('order_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_user_carts')->wherePivotNull('order_id');
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function likedProducts()
    {
        return $this->belongsToMany(Product::class, 'liked_products', 'user_id', 'product_id');

    }

    public function comments()
    {
        return $this->hasMany(Comment::class );
    }



    //Getters
    public function getIsAdminAttribute(): bool
    {
        return $this->roles->contains('title', RoleEnum::ADMIN->value);
    }

    public function getCartsTotalSumAttribute()
    {
        return $this->carts->sum('total_sum');
    }

    public function getRoleTitleAttribute()
    {
        return $this->roles->title;
    }




























//
//    public function carts(): HasMany
//    {
//        return  $this->hasMany(Cart::class, 'user_id', 'id')->whereNull('order_id');
//    }
//
//    public function getCartsTotalSumAttribute(): int
//    {
//        return $this->carts->sum('total_sum');
//    }
//
//
//    public function products(): BelongsToMany
//    {
//        return $this->belongsToMany(Product::class, 'product_user_cards')->wherePivotNull('order_id');
//    }
//
//
//    public function orders(): HasMany
//    {
//        return $this->hasMany(Order::class);
//    }
}
