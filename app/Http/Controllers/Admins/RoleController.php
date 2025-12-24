<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admins\Role\IndexRequest;
use App\Http\Requests\Admins\Role\StoreRequest;
use App\Http\Requests\Admins\Role\UpdateRequest;
use App\Http\Resources\CategoryListResource;
use App\Http\Resources\RoleResource;
use App\Models\Category;
use App\Models\Role;
use App\Service\RoleService;
use Illuminate\Http\Response;


class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request)
    {
        $data = $request->validated();
        $roles = Role::filter($data)->orderByDesc('created_at')
            ->paginate($data['per_page'], ['*'], 'page', $data['page']);
        $roles = RoleResource::collection($roles)->resolve();
        if ($request->wantsJson()) {
            return $roles;
        }
        return inertia('Admins/Role/Index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Admins/Role/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validationData();
        $role = RoleService::store($data);
        return RoleResource::make($role)->resolve();
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        $role = RoleResource::make($role)->resolve();
        return inertia('Admins/Role/Show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        $role = RoleResource::make($role)->resolve();
        return inertia('Admins/Role/Edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Role $role)
    {
        $data = $request->validated();
        $role = RoleService::update($role, $data);
        return RoleResource::make($role)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();
        return response(['message' => 'success'],
        Response::HTTP_OK);
    }
}
