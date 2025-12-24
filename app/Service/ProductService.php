<?php

namespace App\Service;

use App\Models\LikedProduct;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public static function indexByCategories(Collection $categoryChildren, array $data): Collection
    {
        $products = Product::byCategories($categoryChildren)->filter($data);
        $likedProductIds = LikedProduct::where('user_id', auth()->id())->get('product_id')
            ->pluck('product_id')->toArray();
        foreach ($products as $product) {
            if (in_array($product->id, $likedProductIds)) {
                $product->is_liked = true;
            }
        }
//        return $products->distinct('parent_id')->get();
        return $products->get();
//        if (isset($data['filters']['integer']['from'])) {
//            $products->whereHas('paramProducts', function ($query) use ($data) {
//                foreach ($data['filters']['integer']['from'] as $key => $value) {
//                    $query->where('param_id', $key)->whereRaw('CAST(value as INT) >= ?',  $value);
//                }
//            });
//        }
//        if (isset($data['filters']['integer']['to'])) {
//            $products->whereHas('paramProducts', function ($query) use ($data) {
//                foreach ($data['filters']['integer']['to'] as $key => $value) {
//                    $query->where('param_id', $key)->whereRaw('CAST(value as INT) <= ?', $value);
//                }
//            });
//        }
//        if (isset($data['filters']['checkbox'])) {
//            $products->whereHas('paramProducts', function ($query) use ($data) {
//                foreach ($data['filters']['checkbox'] as $key => $value) {
//                    $query->where('param_id', $key)->where('value', $value);
//                }
//            });
//        }
//
//        if (isset($data['filters']['select'])) {
//            $products->whereHas('paramProducts', function ($query) use ($data) {
//                foreach ($data['filters']['select'] as $key => $value) {
//                    $query->where('param_id', $key)->whereIn('value', $value);
//                }
//            });
//        }
    }

    public static function store(array $data): Product
    {
        try {
            DB::beginTransaction();
            $product = Product::create($data['product']);
            ProductService::attachBatchParams($product, $data);
            ImageService::storeBatch($product, $data);
            DB::commit();
        } catch (\Exception $exception) {
            abort(500, 'store transaction failed');
            DB::rollBack();
        }
        $product->update([
            'user_id' => auth()->user()->id
        ]);
        $product->save();
        return $product;
    }

    public static function update(Product $product, array $data): Product
    {
        try {
            DB::beginTransaction();
            $product->update($data['product']);
            ProductService::syncBatchParams($product, $data);
            ImageService::storeBatch($product, $data);
            DB::commit();
        } catch (\Exception $exception) {
            abort(500, 'store transaction failed');
            DB::rollBack();
        }
        return $product->fresh();
    }

    public static function attachBatchParams(Product $product, array $data): void
    {
        foreach ($data['params'] as $param) {
            $product->params()->attach($param['id'], [
                'value' => $param['value']
            ]);

        };
    }

    public static function syncBatchParams(Product $product, array $data): void
    {
        $product->params()->detach();
        ProductService::attachBatchParams($product, $data);
    }

    public static function replicate(Product $product): Product
    {

        try {
            DB::beginTransaction();
            $cloneProduct = $product->replicate();
            $cloneProduct->article = fake()->randomNumber(7);
            $cloneProduct->parent_id = $product->id;
            $cloneProduct->push();
            ImageService::replicateBatch($product, $cloneProduct);
            ParamProductService::replicateBatch($product, $cloneProduct);
            DB::commit();
        } catch (\Exception $exception) {
            abort(500, 'replicate transaction failed');
            DB::rollBack();
        }
        return $cloneProduct;
    }

    public static function show(Product $product)
    {
        $likedProductIds = LikedProduct::where('user_id', auth()->id())->get('product_id')
            ->pluck('product_id')->toArray();

        if (in_array($product->id, $likedProductIds)) {
            $product->is_liked = true;
        }
        return $product;
    }
}
