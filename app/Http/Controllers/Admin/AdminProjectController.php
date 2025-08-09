<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminProjectController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->email !== 'admin@vampior.com') {
            abort(403, 'Access denied. Admin only.');
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $projects = Project::with('user')->latest()->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $this->checkAdmin();

        $users = User::where('role', 'customer')->get();
        return view('admin.projects.create', compact('users'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'progress' => 'nullable|integer|min:0|max:100',
            'assigned_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:assigned_date'
        ]);

        // Set default progress if not provided
        if (!isset($validated['progress'])) {
            $validated['progress'] = 0;
        }

        Project::create($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $this->checkAdmin();
        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $this->checkAdmin();
        $users = User::where('role', 'customer')->get();
        return view('admin.projects.edit', compact('project', 'users'));
    }


    public function update(Request $request, Project $project)
    {
        $this->checkAdmin();
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'progress' => 'required|integer|min:0|max:100',
            'assigned_date' => 'required|date',
            'deadline' => 'required|date|after_or_equal:assigned_date'
        ]);

        $project->update($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->checkAdmin();
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
