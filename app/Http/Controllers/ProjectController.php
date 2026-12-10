<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index()
    {
        return Inertia::render('Projects/Index', [
            'projects' => Project::latest()->get(),
        ]);
    }

    public function store(ProjectRequest $request)
    {
        Project::create($request->validated());
        return back();
    }

    public function update(ProjectRequest $request, Project $project)
    {
        $project->update($request->validated());
        return back();
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return back();
    }
}