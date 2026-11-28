<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use App\Models\User;

class UserController extends Controller
{
    public function getprofile(int $id)
    {
        $profile = User::find($id)->profile;

        return response()->json($profile, 200);
    }

    public function updateprofile(UpdateProfileRequest $request, int $id)
    {
        $profile = Profile::findOrFail($id);
        $profile->update($request->validated());

        return response()->json($profile, 201);
    }

    public function getusertasks(int $id)
    {
        $tasks = User::find($id)->tasks;

        return response()->json($tasks, 200);
    }
}
