<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Apply authentication middleware so only logged-in users access these methods.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of projects belonging ONLY to the authenticated user.
     */
    public function index()
    {
        $projects = Project::where('user_id', Auth::id())->get();

        return view('projects.index', ['projects' => $projects]);
    }

    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource with the authenticated user's ID.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
        ]);

        $project = new Project;
        $project->name = $request->name;
        $project->description = $request->description;
        $project->user_id = Auth::id(); // Assign ownership
        $project->save();

        return redirect()->route('projects.index')->with('success', 'Project saved successfully!');
    }

    /**
     * Display the specified resource only if it belongs to the user.
     */
    public function show(string $id)
    {
        $project = Project::where('user_id', Auth::id())->findOrFail($id);

        return view('projects.show', ['project' => $project]);
    }

    /**
     * Show the form for editing (restricted to owner).
     */
    public function edit(string $id)
    {
        $project = Project::where('user_id', Auth::id())->findOrFail($id);

        return view('projects.edit', ['project' => $project]);
    }

    /**
     * Update the specified resource (restricted to owner).
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
        ]);

        $project = Project::where('user_id', Auth::id())->findOrFail($id);
        $project->name = $request->name;
        $project->description = $request->description;
        $project->save();

        return redirect()->route('projects.index')->with('success', 'Project updated successfully!');
    }

    /**
     * Remove the specified resource (restricted to owner).
     */
    public function destroy(string $id)
    {
        $project = Project::where('user_id', Auth::id())->findOrFail($id);
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully!');
    }
}
