<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\Profile;
use App\Models\User;
use Ramsey\Uuid\Type\Integer;

class UserController extends Controller
{
    public function getprofile(Integer $id)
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
}
