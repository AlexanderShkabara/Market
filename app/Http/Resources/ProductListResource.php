<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductListResource extends JsonResource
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
            'article' => $this->article,
            'description' => $this->description,
            'parent_id' => $this->parent_id,
            'content' => $this->content,
            'price' => $this->price,
            'old_price' => $this->old_price,
            'qty' => $this->qty,
//            'category_id' => $this->category_id,
//            'category_title' => $this->category_title,
//            'product_group_id' => $this->product_group_id,
//            'product_group_title' => $this->product_group_title,
//            'images' => ImageResource::collection($this->images)->resolve(),
//            'params' => ParamListResource::collection($this->params)->resolve(),
//            'has_children' => $this->has_children,
            'has_children_index' => $this->has_children_index,
//            'has_params' => $this->has_params,
            'preview_image_url' => $this->preview_image_url,
        ];
    }
}
