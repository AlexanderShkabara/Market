<?php

namespace App\Http\Resources;

use App\Enums\ParamTypeEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ParamListResource extends JsonResource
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
            'title' => $this->title,
            'filter_type' => $this->filter_type,
            'filter_type_title' => $this->filter_type_title,
            'value' => $this->getOriginal('pivot_value'),
            'created_at' => $this->created_at->format('Y-m-d'),
        ];
    }
}
