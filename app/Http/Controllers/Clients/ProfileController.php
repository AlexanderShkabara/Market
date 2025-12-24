<?php

namespace App\Http\Controllers\Clients;

use App\Enums\ParamTypeEnum;
use App\Enums\Profile\ProfileGenderEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\Profile\UpdateRequest;
use App\Http\Resources\CommentResource;
use App\Http\Resources\ProductListResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use App\Service\ProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class ProfileController extends Controller
{
    public function show(Profile $profile)
    {
        $profile = ProfileResource::make($profile)->resolve();
        $products = ProductListResource::collection(auth()->user()->likedProducts)->resolve();
        $comments = CommentResource::collection(auth()->user()->comments)->resolve();
        return inertia('Clients/Profile/Show', compact( 'profile', 'products', 'comments'));
    }

    public function edit(Profile $profile)
    {
        $profile = ProfileResource::make($profile)->resolve();
        $genders = ProfileGenderEnum::collection();
        return inertia('Clients/Profile/Edit', compact('profile', 'genders'));
    }

    public function update(Profile $profile, UpdateRequest $request)
    {
        $data = $request->validated();
        $profile = ProfileService::update($profile, $data);
        return ProfileResource::make($profile)->resolve();

    }


    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
