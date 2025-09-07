<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\TaskRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $tasks = DB::table('tasks')
        //     ->orderBy('due_date', 'asc')
        //     ->simplePaginate(3);

        $page = request('page', 1); // current page
        $perPage = $request->get('per_page', 5);

        $results = DB::select("SELECT * FROM tasks ORDER BY due_date ASC LIMIT ? OFFSET ?", [
            $perPage,
            ($page - 1) * $perPage
        ]);

        $total = DB::table('tasks')->count();

        $tasks = new \Illuminate\Pagination\LengthAwarePaginator(
            Task::hydrate($results),
            $total,
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        $totalTasks     = Task::count();
        $pendingTasks   = Task::where('status', 'pending')->count();
        $completedTasks = Task::where('status', 'completed')->count();
        $overdueTasks   = Task::where('status', 'pending')->whereDate('due_date', '<', now())->count();

        return view('tasks.index', compact('tasks', 'perPage', 'totalTasks', 'pendingTasks', 'completedTasks', 'overdueTasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskRequest $request)
    {
        // $validated['user_id'] = Auth::id();

        $validated = $request->validated();
        $validated['user_id'] = Auth::id();
        Task::create($validated);
        return redirect()->route('tasks.index')->with('success', 'Task created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $task = DB::select("SELECT * FROM tasks WHERE id=?", [$task->id]);
        $task = $task[0] ?? null;

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskRequest $request, Task $task)
    {
        $task->update($request->validated());

        return redirect()->route('tasks.index')->with('success', 'Task updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }
}
