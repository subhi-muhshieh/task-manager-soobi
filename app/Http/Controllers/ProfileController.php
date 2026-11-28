<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function store(StoreProfileRequest $request)
    {
        $profile = Profile::create($request->validated());

        return response()->json([
            'message' => 'profile created successfully. ',
            'profile' => $profile,
        ], 201);
    }

    public function show(int $id)
    {
        $profile = Profile::where('user_id', $id)->first();

        return response()->json($profile, 200);
    }
}
