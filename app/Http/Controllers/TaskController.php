<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Category;
use App\Models\Task;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request)
    {
        $userId = Auth::user()->id;
        $validateData = $request->validated();
        $validateData['user_id'] = $userId;
        $task = Task::create($validateData);

        return response()->json($task, 201);
    }

    public function getAllTasks()
    {
        $tasks = Task::all();

        return response($tasks);
    }

    public function index()
    {
        $tasks = Auth::user()->tasks;

        return response($tasks);
    }

    public function getTasksByPriority()
    {
        $tasks = Auth::user()->tasks()->orderByRaw("FIELD(Priority, 'high','medium','low')")->get();

        return response($tasks);
    }

    public function update(UpdateTaskRequest $request, int $id)
    {
        $user_id = Auth::user()->id;
        $task = Task::findOrFail($id);
        if ($task->user_id != $user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->update($request->validated());

        return response()->json($task, 200);
    }

    public function show(int $id)
    {
        $task = Task::findOrFail($id);

        return response()->json($task, 200);
    }

    public function destroy(int $id)
    {
        try {
            $task = Task::findOrFail($id);
            $task->delete();

            return response()->json('Task deleted successfully', 204);

        } catch (ModelNotFoundException $m) {
            return response()->json([
                'error' => 'Task not found',
                'details' => $m->getMessage(),
            ], 404);
        } catch (Exception $m) {
            return response()->json([
                'error' => 'Something went wrong while deleting the task',
                'details' => $m->getMessage(),
            ], 404);
        }

    }

    public function gettaskuser(int $id)
    {
        $user = Task::find($id)->user;

        return response()->json($user, 200);
    }

    public function addCategoriesToTask(Request $request, int $taskId)
    {
        $task = Task::findOrFail($taskId);
        $task->categories()->attach($request->category_id);

        return response()->json('Category attached successfully', 200);
    }

    public function getTaskCategories(int $taskId)
    {
        $categories = Task::findOrFail($taskId)->categories;

        return response()->json($categories, 200);
    }

    public function getCategoriesTask(int $categoryId)
    {
        $tasks = Category::findOrFail($categoryId)->tasks;

        return response()->json($tasks, 200);
    }

    public function addToFavourites(int $taskId)
    {
        Task::findOrFail($taskId);
        Auth::user()->favouriteTasks()->syncWithoutDetaching($taskId);

        return response()->json(['message' => 'Task added to favourites!'], 200);
    }

    public function removeFromFavourites(int $taskId)
    {
        Task::findOrFail($taskId);
        Auth::user()->favouriteTasks()->detach($taskId);

        return response()->json(['message' => 'Task removed from favourites.'], 200);
    }

    public function getFavouriteTasks()
    {
        $favouriteTasks = Auth::user()->favouriteTasks;

        return response()->json([
            'status' => 'success',
            'data' => $favouriteTasks,
        ], 200);
    }
}
