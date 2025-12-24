<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admins\User\IndexRequest;
use App\Http\Requests\Admins\User\StoreRequest;
use App\Http\Requests\Admins\User\UpdateRequest;
use App\Http\Resources\UserResource;
use App\Models\Role;
use App\Models\User;
use App\Service\UserService;
use Illuminate\Http\Response;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request)
    {
        $data = $request->validated();
        $users = User::filter($data)->orderByDesc('created_at')
            ->paginate($data['per_page'], ['*'], 'page', $data['page']);
        $users = UserResource::collection($users)->resolve();
        if ($request->wantsJson()) {
            return $users;
        }
        return inertia('Admins/User/Index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        return inertia('Admins/User/Create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $user = UserService::store($data);
        return UserResource::make($user)->resolve();
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user = UserResource::make($user)->resolve();
        return inertia('Admins/User/Show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        $user = UserResource::make($user)->resolve();
        return inertia('Admins/User/Edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, User $user)
    {
        $data = $request->validated();
        $user = UserService::update($user, $data);
        return UserResource::make($user)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return response(['message' => 'success'],
        Response::HTTP_OK);
    }
}
