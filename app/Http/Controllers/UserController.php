<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Mail\WelcomeMail;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|max:255|unique:users,email|email',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        Mail::to($user->email)->send(new WelcomeMail($user));

        return response()->json([
            'message' => 'User registered successfully',
            'User' => $user],
            201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        if (! Auth::attempt($request->only('email', 'password'))) {

            return response()->json([
                'message' => 'invalid email or password',
            ], 401
            );
        }
        $user = User::where('email', $request->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Logged in successfully',
            'User' => $user,
            'Token' => $token],
            200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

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

    public function getuser()
    {
        $user_id = Auth::user()->id;
        $userData = User::with('profile')->findOrFail($user_id);

        return new UserResource($userData);
    }
}
