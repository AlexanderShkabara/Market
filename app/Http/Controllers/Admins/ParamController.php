<?php

namespace App\Http\Controllers\Admins;

use App\Enums\ParamTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admins\Param\IndexRequest;
use App\Http\Requests\Admins\Param\StoreRequest;
use App\Http\Requests\Admins\Param\UpdateRequest;
use App\Http\Resources\ParamListResource;
use App\Http\Resources\ParamResource;
use App\Http\Resources\RoleResource;
use App\Models\Param;
use App\Models\Role;
use App\Service\ParamService;
use Illuminate\Http\Response;

class ParamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexRequest $request)
    {
        $data = $request->validated();
        $params = Param::filter($data)->get();
        $params = ParamListResource::collection($params)->resolve();
        if ($request->wantsJson()) {
            return $params;
        }
        return inertia('Admins/Param/Index', compact('params'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $filterTypes = ParamTypeEnum::collection();
        return inertia('Admins/Param/Create', compact('filterTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $param = ParamService::store($data);
        return ParamResource::make($param)->resolve();
    }

    /**
     * Display the specified resource.
     */
    public function show(Param $param)
    {
        $param = ParamListResource::make($param)->resolve();
        return inertia('Admins/Param/Show', compact('param'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Param $param)
    {
        $filterTypes = ParamTypeEnum::collection();
        $param = ParamResource::make($param)->resolve();
        return inertia('Admins/Param/Edit', compact('param', 'filterTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Param $param)
    {
        $data = $request->validated();
        $param = ParamService::update($param, $data);
        return ParamResource::make($param)->resolve();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Param $param)
    {
        $param->delete();
        return response(['message' => 'success'],
            Response::HTTP_OK);
    }
}
