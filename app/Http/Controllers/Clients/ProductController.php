<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\Category\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\ProductResource;
use App\Mappers\Clients\ProductMapper;
use App\Models\Comment;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = ProductResource::collection(Product::whereNull('parent_id')->get())->resolve();
        return inertia('Clients/Product/Index', compact('products'));
    }

    public function show(Product $product)
    {
        return inertia('Clients/Product/Show', ProductMapper::show($product));
    }

    public function toggleLike(Product $product)
    {
        $res = auth()->user()->likedProducts()->toggle($product->id);

        $data['is_liked'] = count($res['attached']) > 0;
        $data['likes_count'] = $product->likedUsers()->count();
        return $data;
    }

    public function comment(Product $product, CommentRequest $request)
    {
        $data = $request->validated();
        $data['product_id'] = $product->id;
        $data['user_id'] = auth()->id();

        $comment = Comment::create($data);

        return new CommentResource($comment);
    }


    public function commentList(Product $product)
    {
        $comments = $product->comments()->latest()->get();
        return CommentResource::collection($comments);
    }
}
