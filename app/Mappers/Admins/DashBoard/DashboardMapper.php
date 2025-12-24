<?php

namespace App\Mappers\Admins\DashBoard;

use App\Http\Resources\CategoryResource;
use App\Http\Resources\ParamWithValuesResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Order;
use App\Models\Param;
use App\Models\Product;
use App\Models\ProductGroup;
use App\Models\Role;
use App\Models\User;
use App\Service\CategoryService;
use App\Service\ParamService;
use App\Service\ProductService;

class DashboardMapper
{
    public static function index(): array
    {
        return [
        'productGroupsCount' => ProductGroup::query()->count(),
        'categoriesCount' => Category::query()->count(),
        'productsCount' => Product::query()->count(),
        'paramsCount' => Param::query()->count(),
        'rolesCount' => Role::query()->count(),
        'ordersCount' => Order::query()->count(),
        'usersCount' => User::query()->count(),
        ];
    }




}
