<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;

class TaskController extends Controller
{
    public function store(StoreTaskRequest $request)
    {
        $task = Task::create($request->validated());

        return response()->json($task, 201);
    }

    public function index()
    {
        $tasks = Task::all();

        return response($tasks);
    }

    public function update(UpdateTaskRequest $request, int $id)
    {
        $task = Task::findOrFail($id);
        $task->update($request->validated());

        return response()->json($task, 200);
    }

    public function get_info(int $id)
    {
        $task = Task::findOrFail($id);

        return response()->json($task, 200);
    }

    public function destroy(int $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json(null, 204);
    }
}
