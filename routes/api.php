<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('profiles', [ProfileController::class, 'store']);
Route::get('profile/{id}', [ProfileController::class, 'show']);

Route::get('user/{id}/profiles', [UserController::class, 'getprofile']);
Route::put('user/{id}/profiles', [UserController::class, 'updateprofile']);
Route::get('user/{id}/tasks', [UserController::class, 'getusertasks']);

Route::get('tasks/{id}/user', [TaskController::class, 'gettaskuser']);
Route::apiResource('tasks', TaskController::class);

Route::post('tasks/{taskId}/categories', [TaskController::class, 'addCategoriesToTask']);
Route::get('tasks/{taskId}/categories', [TaskController::class, 'getTaskCategories']);
Route::get('categories/{categoryId}/tasks', [TaskController::class, 'getCategoriesTask']);

Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
Route::post('logout', [UserController::class, 'logout'])->middleware('auth:sanctum');
