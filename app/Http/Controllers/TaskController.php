<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaskController extends Controller
{
    private array $defaultTasks = [
        [
            'id' => 1,
            'title' => 'Learn Laravel',
            'description' => 'Study routing, controllers, and Blade.'
        ],
        [
            'id' => 2,
            'title' => 'Complete Internship Task',
            'description' => 'Build the Task Tracker project.'
        ]
    ];

    public function index()
    {
        $tasks = session()->get('tasks', $this->defaultTasks);

        return view('tasks.index', [
            'tasks' => $tasks
        ]);
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:10'
        ]);

        $tasks = session()->get('tasks', $this->defaultTasks);
        $tasks[] = [
            'id' => count($tasks) + 1,
            'title' => $request->input('title'),
            'description' => $request->input('description')
        ];

        session()->put('tasks', $tasks);

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully!');
    }

    public function show($id)
    {
        return view('tasks.show', [
            'id' => $id
        ]);
    }

    public function edit($id)
    {
        return view('tasks.edit', [
            'id' => $id
        ]);
    }

public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required|min:3',
        'description' => 'required|min:10'
    ]);

    return redirect()->route('tasks.index')
        ->with('success', 'Task updated successfully!');
}

public function destroy($id)
{
    $tasks = session()->get('tasks', $this->defaultTasks);

    $tasks = array_values(array_filter($tasks, function ($task) use ($id) {
        return $task['id'] != $id;
    }));

    session()->put('tasks', $tasks);

    return redirect()->route('tasks.index')
        ->with('success', 'Task deleted successfully!');
}
}