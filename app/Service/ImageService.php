<?php

namespace App\Service;

use App\Models\Image;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImageService
{
    public static function storeBatch(Product $product, array $data): void
    {
        foreach ($data['images'] as $image) {
            $product->images()->create([
                'path' => Storage::disk('public')->put('/images', $image)
            ]);
        }
    }

    public static function destroy($image): void
    {
        Storage::disk('public')->delete($image->path);
        $image->delete();
    }

    public static function replicateBatch(Product $product, Product $cloneProduct)
    {
        foreach ($product->images as $image) {
            $cloneProductImage = $image->replicate();
            $cloneProductImage->product_id = $cloneProduct->id;
            $cloneProductImage->push();
        }
    }
}
