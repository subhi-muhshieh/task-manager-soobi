<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('profiles', [ProfileController::class, 'store']);
    Route::get('profile/{id}', [ProfileController::class, 'show']);

    Route::prefix('user')->group(function () {
        Route::get('/{id}/profiles', [UserController::class, 'getprofile']);
        Route::put('/{id}/profiles', [UserController::class, 'updateprofile']);
        Route::get('/{id}/tasks', [UserController::class, 'getusertasks']);
    });

    Route::prefix('tasks')->group(function () {
        Route::get('/{id}/user', [TaskController::class, 'gettaskuser']);

        Route::apiResource('', TaskController::class);

        Route::post('/{taskId}/categories', [TaskController::class, 'addCategoriesToTask']);
        Route::get('/{taskId}/categories', [TaskController::class, 'getTaskCategories']);

        Route::post('/{id}/favourite', [TaskController::class, 'addToFavourites']);
        Route::delete('/{id}/favourite', [TaskController::class, 'removeFromFavourites']);
        Route::get('/favourites', [TaskController::class, 'getFavouriteTasks']);

    });

    Route::get('task/all', [TaskController::class, 'getAllTasks'])->middleware('CheckUser');
    Route::get('task/ordered', [TaskController::class, 'getTasksByPriority']);

    Route::get('categories/{categoryId}/tasks', [TaskController::class, 'getCategoriesTask']);

    Route::post('logout', [UserController::class, 'logout']);
});
Route::post('register', [UserController::class, 'register']);
Route::post('login', [UserController::class, 'login']);
