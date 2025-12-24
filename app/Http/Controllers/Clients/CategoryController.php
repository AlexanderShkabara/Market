<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\Category\ProductIndexRequest;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ParamWithValuesResource;
use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Mappers\Clients\CategoryMapper;
use App\Models\Category;
use App\Service\CategoryService;
use App\Service\ParamService;
use App\Service\ProductService;

class CategoryController extends Controller
{

    public function index()
    {
        $categories = CategoryResource::collection(Category::whereNull('parent_id')->get())->resolve();
        return inertia('Clients/Category/Index', compact('categories'));
    }


    public function productIndex(Category $category, ProductIndexRequest $request)
    {
        $data = $request->validated();
        if ($request->wantsJson()) {
            return CategoryMapper::productIndexAsJson($category, $data);
        }
        return inertia('Clients/Category/ProductIndex', CategoryMapper::productIndex($category, $data));
    }
}
