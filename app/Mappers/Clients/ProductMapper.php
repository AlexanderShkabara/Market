<?php

namespace App\Mappers\Clients;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\ProductShowResource;
use App\Models\Product;
use App\Service\CategoryService;
use App\Service\ParamProductService;
use App\Service\ProductService;
use App\Services\NoteService;

class ProductMapper
{
    public static function show(Product $product): array
    {
        $breadcrumbs = CategoryService::getCategoryParents($product->category);
        $product = ProductService::show($product);


        return [
        'breadcrumbs' => CategoryResource::collection($breadcrumbs->push($product->category))->resolve(),
        'paramProducts' => ParamProductService::getGroupedByParamArray($product),
        'product' => ProductShowResource::make($product)->resolve(),
        ];

    }
}
