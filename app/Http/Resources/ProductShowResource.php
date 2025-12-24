<?php

namespace App\Http\Resources;

use App\Http\Resources\Cart\CartResource;
use App\Http\Resources\Image\ImageResource;
use App\Http\Resources\Param\ParamWithPivotValueResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductShowResource extends JsonResource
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
            'category_id' => $this->category_id,
            'category_title' => $this->category_title,
            'product_group_id' => $this->product_group_id,
            'product_group_title' => $this->product_group_title,
            'grouped_params' => $this->grouped_params,
            'cart' => CartResource::make($this->cart)->resolve(),
            'group_products' => ProductListResource::collection($this->group_products)->resolve(),
            'category_products' => ProductListResource::collection($this->category_products)->resolve(),
            'images' => ImageResource::collection($this->images)->resolve(),
            'params' => ParamListResource::collection($this->params)->resolve(),
            'children' => $this->children,
            'has_children' => $this->has_children,
            'has_params' => $this->has_params,
            'preview_image_url' => $this->preview_image_url,
            'is_liked' => $this->is_liked ?? false,
            'likes_count' => $this->likedUsers->count(),
            'comments_count' => $this->comments_count,
        ];
    }
}
