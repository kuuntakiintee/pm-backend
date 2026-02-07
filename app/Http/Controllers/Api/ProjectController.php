<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return response()->json(Project::with('tasks.assignee')->latest()->paginate(6));
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $project->update($request->only(['project_name', 'status']));
        
        return response()->json(['success' => true, 'data' => $project]);
    }

    public function show($id)
    {
        $project = Project::with('tasks.assignee')->find($id);

        if (!$project) {
            return response()->json([
                'message' => 'Project not found'
            ], 404);
        }

        return response()->json($project);
    }

    public function store(Request $request)
    {
        $project = Project::create([
            'project_name' => $request->project_name,
            'pm_id' => $request->user()->id 
        ]);

        return response()->json(['success' => true, 'data' => $project]);
    }

    public function destroy($id) 
    {
        Project::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}