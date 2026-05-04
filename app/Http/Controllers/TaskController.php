<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller {
    public function __construct() {
        $this->middleware('auth');
    }

    public function index(Request $request) {
        $query = Task::where('user_id', Auth::id());
        if ($request->status) $query->where('status', $request->status);
        if ($request->priority) $query->where('priority', $request->priority);

        $tasks = $query->latest()->paginate(10);
        $stats = [
            'total'       => Task::where('user_id', Auth::id())->count(),
            'pending'     => Task::where('user_id', Auth::id())->where('status','pending')->count(),
            'in_progress' => Task::where('user_id', Auth::id())->where('status','in_progress')->count(),
            'completed'   => Task::where('user_id', Auth::id())->where('status','completed')->count(),
        ];
        return view('tasks.index', compact('tasks','stats'));
    }

    public function create() {
        return view('tasks.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,in_progress,completed',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',
        ]);
        $validated['user_id'] = Auth::id();
        Task::create($validated);
        return redirect()->route('tasks.index')->with('success','Task created successfully!');
    }

    public function edit(Task $task) {
        abort_if($task->user_id !== Auth::id(), 403);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, Task $task) {
        abort_if($task->user_id !== Auth::id(), 403);
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:pending,in_progress,completed',
            'priority'    => 'required|in:low,medium,high',
            'due_date'    => 'nullable|date',
        ]);
        $task->update($validated);
        return redirect()->route('tasks.index')->with('success','Task updated!');
    }

    public function destroy(Task $task) {
        abort_if($task->user_id !== Auth::id(), 403);
        $task->delete();
        return redirect()->route('tasks.index')->with('success','Task deleted!');
    }
}
