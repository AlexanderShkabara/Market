<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'user_id' => $this->user_id,
            'status' => $this->status,
            'created_at' => $this->created_at->format('Y-m-d'),
            'carts' => CartWithProductResource::collection($this->carts)->resolve(),
            'user' => UserResource::make($this->user)->resolve(),
            'status_title' => $this->status_title,
            'total_sum' => $this->total_sum,
        ];
    }
}
