<?php


use App\Http\Controllers\Admins\DashboardController;

use App\Http\Controllers\Admins\CategoryController;
use App\Http\Controllers\Admins\OrderController;
use App\Http\Controllers\Admins\ParamController;
use App\Http\Controllers\Admins\ProductController;
use App\Http\Controllers\Admins\ProductGroupController;
use App\Http\Controllers\Admins\RoleController;
use App\Http\Middleware\IsAdminMiddleware;
use Illuminate\Support\Facades\Route;


Route::redirect('/', 'clients/categories');
Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard')->prefix('admins')->middleware(['auth', IsAdminMiddleware::class]);


Route::name('admins.')->prefix('admins')->middleware(['auth', IsAdminMiddleware::class])->group(function () {
    Route::get('product-groups/{productGroup}/products', [ProductGroupController::class, 'indexChildren'])->name('productGroups.products.index');


    Route::get('products/{product}/children', [ProductController::class, 'indexChild'])->name('products.children.index');
    Route::post('products/{product}/replicate', [ProductController::class, 'replicate'])->name('products.replicate');


    Route::resource('params', ParamController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('users', \App\Http\Controllers\Admins\UserController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('product-groups', ProductGroupController::class)
        ->parameters(['product-groups' => 'productGroup']);

    Route::delete('images/{image}', [\App\Http\Controllers\Admins\ImageController::class, 'destroy'])->name('images.destroy');
});


//Route::prefix('admin')->name('admin.')->middleware(['auth', IsAdminMiddleware::class])->group(function () {
//    Route::resource('products', ProductController::class);
//    Route::resource('params', ParamController::class);
//    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);
//    Route::resource('product-groups', ProductGroupController::class)->parameters(['product-groups' => 'productGroup']);
//
//    Route::get('products/{product}/children', [ProductController::class, 'indexChild'])->name('products.children.index');
//    Route::post('products/{product}/replicate', [ProductController::class, 'replicate'])->name('products.replicate');
//    Route::delete('images/{image}', [ImageController::class, 'destroy'])->name('images.destroy');
//});
