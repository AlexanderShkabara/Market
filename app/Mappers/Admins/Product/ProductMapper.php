<?php

namespace App\Mappers\Admins\Product;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\ParamResource;
use App\Http\Resources\ParamWithValuesResource;
use App\Http\Resources\ProductGroupResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Order;
use App\Models\Param;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Role;
use App\Service\CategoryService;
use App\Service\ParamService;
use App\Service\ProductService;

class ProductMapper
{
    public static function create(): array
    {
        return [
        'categories' => CategoryResource::collection(Category::all())->resolve(),
        'params' => ParamResource::collection(Param::all())->resolve(),
        'productGroups' => ProductGroupResource::collection(ProductGroup::all())->resolve(),
        ];
    }

    public static function edit(Product $product): array
    {
        return [
            'product' =>  ProductResource::make($product)->resolve(),
            'categories' => CategoryResource::collection(Category::all())->resolve(),
            'params' => ParamResource::collection(Param::all())->resolve(),
            'productGroups' => ProductGroupResource::collection(ProductGroup::all())->resolve(),
        ];
    }




}
