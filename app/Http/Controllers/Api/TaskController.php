<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function store(Request $request)
    {
        $task = Task::create($request->all());
        return response()->json(['success' => true, 'data' => $task]);
    }

    public function myTasks(Request $request)
    {
        $query = Task::where('assigned_to', $request->user()->id)
                    ->with('project')
                    ->latest();

        if ($request->has('project_id') && $request->project_id != '') {
            $query->where('project_id', $request->project_id);
        }

        return response()->json($query->paginate(5));
    }

    public function updateStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $user = $request->user();

        if ($user->role !== 'pm' && $task->assigned_to != $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $task->update($request->only(['status', 'task_name', 'assigned_to']));

        return response()->json(['success' => true, 'data' => $task]);
    }
    public function destroy($id) 
    {
        Task::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    public function allTasks()
    {
        return response()->json(Task::with(['project', 'assignee'])->latest()->paginate(10));
    }

}