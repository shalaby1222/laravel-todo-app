<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public function index()
    {
        $tasks = Task::all();
        return view('tasks.index', ['tasks' => $tasks]);
    }


    public function create()
    {
        return view('tasks.create');
    }


    public function store(StoreTaskRequest $request)
    {
        $data = $request->validated();
        Task::create($data);
        return to_route('tasks.index');
    }


    public function edit(Task $task)
    {
        return view('tasks.edit', ['task' => $task]);
    }

    public function update(StoreTaskRequest $request, Task $task)
    {
        $data = $request->validated();
        $task->update($data);
        return to_route('tasks.index');
    }


    public function destroy(Task $task)
    {
        $task->delete();
        return to_route('tasks.index');
    }
}
