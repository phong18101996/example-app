<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\ProjectRepository;
use App\Models\Project;

class ProjectController extends Controller
{
    protected $projects;

    public function __construct(ProjectRepository $repository)
    {
        $this->middleware('auth:sanctum');
        $this->projects = $repository;
    }

    public function index()
    {
        return $this->projects->all();
    }

    public function show(Project $project)
    {
        return $this->projects->find($project->id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:planned,active,completed,archived',
            'started_at' => 'nullable|date',
            'ended_at' => 'nullable|date|after_or_equal:started_at',
        ]);

        $project = $this->projects->create($data);

        return $project->load('tasks');
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:planned,active,completed,archived',
            'started_at' => 'nullable|date',
            'ended_at' => 'nullable|date|after_or_equal:started_at',
        ]);

        return $this->projects->update($project, $data);
    }

    public function destroy(Project $project)
    {
        $this->projects->delete($project);
        return response()->json(['success' => true]);
    }
}
