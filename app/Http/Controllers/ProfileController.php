<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProfileRequest;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function store(StoreProfileRequest $request)
    {
        $userId = Auth::user()->id;
        $validatedData = $request->validated();
        $validatedData['user_id'] = $userId;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('my photo', 'public');

        }

        $profile = Profile::create($validatedData);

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
