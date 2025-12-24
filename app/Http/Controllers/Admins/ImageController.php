<?php

namespace App\Http\Controllers\Admins;

use App\Enums\ParamTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admins\Param\StoreRequest;
use App\Http\Requests\Admins\Param\UpdateRequest;
use App\Http\Resources\ParamListResource;
use App\Http\Resources\ParamResource;
use App\Models\Image;
use App\Models\Param;
use App\Service\ImageService;
use App\Service\ParamService;
use Illuminate\Http\Response;

class ImageController extends Controller
{

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Image $image)
    {
        ImageService::destroy($image);
        return response()->json([
            'message' => 'deleted'
        ],  Response::HTTP_OK);
    }
}
