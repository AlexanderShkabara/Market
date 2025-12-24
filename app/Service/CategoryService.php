<?php

namespace App\Service;

use App\Http\Resources\ProductResource;
use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;


class CategoryService
{
    public static function store(array $data): Category
    {
        return Category::create($data);
    }

    public static function update(Category $category, array $data): Category
    {
        $category->update($data);
        return $category->fresh();
    }

    public static function getCategoryChildren(Category $category): Collection
    {
        $collection = Category::hydrate([]);
        $categoryChildren = Category::where('parent_id', $category->id)->get();
        foreach ($categoryChildren as $child) {
            $collection = $collection->merge(self::getCategoryChildren($child));
        }
        $collection->push($category);
        return $collection;
    }

    public static function getCategoryParents(Category $category): Collection
    {
        $collection = Category::hydrate([]);
        if ($category->parent_id) {
            $categoryParent = Category::find($category->parent_id);
            $collection->push($categoryParent);
            $collection = $collection->merge(self::getCategoryParents($categoryParent));
        }
        return $collection->reverse();
    }

}
