<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admins\ProductGroup\IndexRequest;
use App\Http\Requests\Admins\ProductGroup\StoreRequest;
use App\Http\Requests\Admins\ProductGroup\UpdateRequest;
use App\Http\Resources\ProductGroupListResource;
use App\Http\Resources\ProductGroupResource;
use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Service\ProductGroupService;
use App\Service\ProductService;
use Illuminate\Http\Response;


class ProductGroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request)
    {
        $data = $request->validated();

        $productGroups = ProductGroup::filter($data)->get();
        $productGroups = ProductGroupListResource::collection($productGroups)->resolve();
        if ($request->wantsJson()) {
            return $productGroups;
        }
        return inertia('Admins/ProductGroup/Index', compact('productGroups'));
    }

    public function indexChildren(ProductGroup $productGroup)
    {
        return ProductResource::collection($productGroup->products)->resolve();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Admins/ProductGroup/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validationData();
        $productGroup = ProductGroupService::store($data);
        return ProductGroupResource::make($productGroup)->resolve();
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductGroup $productGroup)
    {
        $productGroup = ProductGroupResource::make($productGroup)->resolve();
        return inertia('Admins/ProductGroup/Show', compact('productGroup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductGroup $productGroup)
    {
        $productGroup = ProductGroupResource::make($productGroup)->resolve();
        return inertia('Admins/ProductGroup/Edit', compact('productGroup'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, ProductGroup $productGroup)
    {
        $data = $request->validated();
        $productGroup = ProductGroupService::update($productGroup, $data);
        return ProductGroupResource::make($productGroup)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductGroup $productGroup)
    {
        $productGroup->delete();
        return response(['message' => 'success'],
        Response::HTTP_OK);
    }
}
