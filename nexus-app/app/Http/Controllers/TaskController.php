<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display the Nexus (Home Page) with filtering
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        
        // Ensure you ONLY see tasks belonging to the authenticated user
        $query = Task::where('user_id', Auth::id());

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $tasks = $query->orderBy('is_starred', 'desc')
                       ->orderBy('created_at', 'desc')
                       ->get();

        return view('nexus', compact('tasks', 'status'));
    }

    /**
     * Save a newly created task
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_name' => 'required|string|max:255',
            'priority'  => 'required|in:Low,Medium,High',
            'deadline'  => 'nullable|date',
            'status'    => 'nullable|in:todo,in_progress,completed,submitted',
        ]);

        if (!isset($validated['status'])) {
            $validated['status'] = 'todo';
        }

        // Automatic user_id assignment via relationship
        Auth::user()->tasks()->create($validated);

        return back()->with('success', 'Task added to The Nexus!');
    }

    public function toggleStar(Task $task) 
    {
        if ($task->user_id !== Auth::id()) abort(403);
        $task->update(['is_starred' => !$task->is_starred]);
        return back();
    }

    public function update(Request $request, Task $task) 
    {
        if ($task->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'task_name' => 'required|string|max:255',
            'priority'  => 'required|in:Low,Medium,High',
            'deadline'  => 'nullable|date',
            'status'    => 'required|in:todo,in_progress,completed,submitted',
        ]);

        $task->update($validated);
        return back()->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
{
    $task->delete(); // This now automatically Soft Deletes
    return redirect()->back()->with('success', 'Task moved to the Vault! 🗑️');
}

    /**
     * View deleted tasks in The Vault (Shared nexus blade)
     */
    public function vault()
{
    // 1. Get ONLY the tasks that have been soft-deleted
    // 2. Ensure we only get the current user's tasks
    $tasks = Task::onlyTrashed()
                 ->where('user_id', auth()->id())
                 ->get();

    return view('nexus', [
        'tasks' => $tasks,
        'status' => 'vault' // This tells the Blade file to show the Vault UI
    ]);
}

public function restore($id)
{
    // Search the 'trash' specifically for this task ID
    $task = Task::withTrashed()
                ->where('user_id', auth()->id())
                ->findOrFail($id);

    $task->restore();

    return redirect()->route('nexus.index')->with('success', 'Task revived from the Vault! ✨');
}
} // <--- Only ONE closing brace at the very end

