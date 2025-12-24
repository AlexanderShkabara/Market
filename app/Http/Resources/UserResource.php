<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'roles' => RoleResource::collection($this->roles)->first()->resolve() ?? null,
            'likedProducts' => ProductResource::collection($this->likedProducts)->resolve() ?? null,
            'profile' => ProfileResource::make($this->profile)->resolve(),
            'created_at' => $this->created_at->format('Y-m-d'),
            'carts_total_sum' => $this->carts_total_sum ?? null,
            'is_admin' => $this->is_admin ?? null,
        ];
    }
}
