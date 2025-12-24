<?php

use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CategoryController;
use App\Http\Controllers\Client\OrderController;
use App\Http\Controllers\Client\ProductController;
use App\Http\Controllers\Client\TransactionController;
use Illuminate\Support\Facades\Route;


Route::redirect('/', 'clients/categories');
Route::prefix('clients')->name('clients.')->group(function () {
    Route::get('products', [\App\Http\Controllers\Clients\ProductController::class, 'index'])->name('products.index');
    Route::get('products/{product}', [\App\Http\Controllers\Clients\ProductController::class, 'show'])->name('products.show');
    Route::post('products/{product}/toggle_like', [\App\Http\Controllers\Clients\ProductController::class, 'toggleLike'])->name('products.toggleLike');
    Route::post('/products/{product}/comment', [\App\Http\Controllers\Clients\ProductController::class, 'comment'])->name('products.comment');
    Route::get('/products/{product}/comment', [\App\Http\Controllers\Clients\ProductController::class, 'commentList'])->name('products.commentList');

    Route::get('categories/{category}/products', [\App\Http\Controllers\Clients\CategoryController::class, 'productIndex'])->name('categories.products.index');
    Route::get('categories', [\App\Http\Controllers\Clients\CategoryController::class, 'index'])->name('categories.index');

    Route::resource('carts', \App\Http\Controllers\Clients\CartController::class);

    Route::resource('profiles', \App\Http\Controllers\Clients\ProfileController::class);

    Route::post('orders', [\App\Http\Controllers\Clients\OrderController::class, 'store'])->name('orders.store');
    Route::get('orders/{order}/transactions/create', [\App\Http\Controllers\Clients\OrderController::class, 'createTransaction'])->name('orders.transactions.create');
    Route::post('orders/{order}/transactions/store', [\App\Http\Controllers\Clients\OrderController::class, 'storeTransaction'])->name('orders.transactions.store');

    Route::get('few', [\App\Http\Controllers\Clients\OrderController::class, 'few'])->name('few');
});






Route::name('client.')->middleware('auth')->group(function () {
    //  Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('categories/{category}/products', [CategoryController::class, 'productIndex'])->name('categories.products.index');


    Route::resource('/carts', CartController::class);
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}/transactions/create', [OrderController::class, 'createTransaction'])->name('orders.transactions.create');
    Route::post('/orders/{order}/transactions', [OrderController::class, 'storeTransaction'])->name('orders.transactions.store');
});

Route::post('transactions/callbacks', [\App\Http\Controllers\Clients\TransactionController::class, 'callback']);
//Route::post('transactions/callbacks', [TransactionController::class, 'callback']);

