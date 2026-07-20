<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'project_code' => 'required|string|unique:projects',
            'project_name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'status' => 'required|in:active,completed,on_hold',
        ]);

        Project::create($request->all());

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project berhasil ditambahkan!');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'project_code' => 'required|string|unique:projects,project_code,' . $project->id,
            'project_name' => 'required|string|max:255',
            'client_name' => 'required|string|max:255',
            'status' => 'required|in:active,completed,on_hold',
        ]);

        $project->update($request->all());

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project berhasil diupdate!');
    }

    public function destroy(Project $project)
    {
        // Cek apakah project punya RFI
        if ($project->rfis()->count() > 0) {
            return redirect()->route('admin.projects.index')
                             ->with('error', 'Project tidak bisa dihapus karena memiliki RFI terkait!');
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project berhasil dihapus!');
    }
}
