<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Mappers\Admins\DashBoard\DashboardMapper;


class DashboardController extends Controller
{
    public function index()
    {
        return inertia('Admins/Dashboard/Index', DashboardMapper::index());
    }
}
