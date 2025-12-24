<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admins\Product\IndexRequest;
use App\Http\Requests\Admins\Product\StoreRequest;
use App\Http\Requests\Admins\Product\UpdateRequest;
use App\Http\Resources\CategoryListResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ParamListResource;
use App\Http\Resources\ParamResource;
use App\Http\Resources\ProductGroupResource;
use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Mappers\Admins\Product\ProductMapper;
use App\Models\Category;
use App\Models\Param;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Service\ImageService;
use App\Service\ParamProductService;
use App\Service\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use function Symfony\Component\HttpKernel\Log\format;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request)
    {
        $data = $request->validated();
        $products = Product::filters($data)->get();
        $products = ProductListResource::collection($products->whereNull('parent_id'))->resolve();
        if ($request->wantsJson()) {
            return $products;
        }
        return inertia('Admins/Product/Index', compact('products'));
    }

    public function indexChild(Product $product)
    {
        return ProductResource::collection($product->children)->resolve();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Admins/Product/Create', ProductMapper::create());
    }

    public function replicate(Product $product)
    {
        $cloneProduct = ProductService::replicate($product);
        return to_route('admins.products.edit', $cloneProduct->id);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validationData();
        $product = ProductService::store($data);
        return ProductResource::make($product)->resolve();
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product = ProductResource::make($product)->resolve();
        return inertia('Admins/Product/Show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return inertia('Admins/Product/Edit', ProductMapper::edit($product));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Product $product)
    {
        $data = $request->validationData();
        $product = ProductService::update($product, $data);
        return ProductResource::make($product)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return response(['message' => 'success'],
            Response::HTTP_OK);
    }
}
