<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // public function index()
    // {
    //    $tasks = Task::all();

    //    return view('tasks.index', compact('tasks'));
    // }

    public function index(Request $request) 
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $priority = $request->input('priority');
        $overdue = $request->input('overdue');

        $tasks = Task::query()
            ->when($search, function ($query, $search) {
                $query->where('title', 'LIKE', "%{$search}%");
            })

            // filter
            ->when($status !== null && $status !== '', function($query) 
                use ($status) {
                    $query->where('is_completed', $status);
                })

            ->when($priority, function($query, $priority) {
                $query->where('priority', $priority);
            })
             ->when($request->input('overdue') === '1', function ($query) {
                $query->whereDate('due_date', '<' , today()) 
                ->where('is_completed', false);

            })
                ->latest()
                ->get(); 

        return view('tasks.index', compact(
            'tasks', 
            'search',
            'status',
            'priority',
            'overdue'
            ));
    }

    // comapct() creates an array containing the variable name tasks
    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        // Request contains the information submitted by the browser.
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        Task::create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    // Task $task - laravel retrieves the task using its ID. This is called Route Model Binding
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        $task->update($validated);

        return redirect()
            ->route('tasks.index') 
            ->with('success', 'Task updated successfully');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully!');
    }

    public function toggleStatus(Task $task) 
    {
        $task->update([
            'is_completed' => !$task->is_completed,

        ]);

        return redirect() 
            ->route('tasks.index') 
            ->with('success', 'Task status updated successfully');
    }

    public function dashboard() 
    {
        $totalTasks = Task::count();

        $completedTasks = Task::where('is_completed', true)-> count();

        $pendingTasks = Task::where('is_completed', false)->count();

        $overdueTasks = Task::where('is_completed', false) 
            ->whereNotNull('due_date') 
            ->whereDate('due_date', '<', today()) 
            ->count(); 

        $completionRate = $totalTasks > 0 
            ? round(($completedTasks / $totalTasks) * 100) 
            : 0;

        return view('dashboard', compact( 
            'totalTasks',
            'completedTasks',
            'pendingTasks',
            'overdueTasks',
            'completionRate'
        ));
    }
}
