<?php

namespace App\Http\Resources;

use App\Enums\Profile\ProfileGenderEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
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
            'surname' => $this->surname,
            'gender_title' => ProfileGenderEnum::map()[$this->gender] ?? null,
            'birthday_at' => $this->formatted_birthday_at,
            'address' => $this->address,
            'user_id' => $this->user_id,
            'phone' => $this->phone,
            'user' => $this->user,
            'created_at' => $this->created_at->format('Y-m-d'),
        ];
    }
}
