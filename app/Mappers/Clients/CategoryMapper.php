<?php

namespace App\Mappers\Clients;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\ParamWithValuesResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Service\CategoryService;
use App\Service\ParamService;
use App\Service\ProductService;

class CategoryMapper
{
    public static function productIndex(Category $category, array $data): array
    {
        $categoryChildrenTree = CategoryService::getCategoryChildren($category);

        return [
            'params' => ParamWithValuesResource::collection(ParamService::indexByCategories($categoryChildrenTree))->resolve(),
            'products' => ProductResource::collection(ProductService::indexByCategories($categoryChildrenTree, $data))->resolve(),
            'breadcrumbs' => CategoryResource::collection(CategoryService::getCategoryParents($category))->resolve(),
            'categoryChildren' => CategoryResource::collection(($category->children))->resolve(),
            'category' => CategoryResource::make($category)->resolve(),
        ];

    }

    public static function productIndexAsJson(Category $category, array $data): array
    {
        $categoryChildrenTree = CategoryService::getCategoryChildren($category);
        return ProductResource::collection(ProductService::indexByCategories($categoryChildrenTree, $data))->resolve();

    }


}
