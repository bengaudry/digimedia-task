<?php

namespace App\Http\Controllers;

use App\Models\Issue;
use App\Models\Project;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create(int $project_id)
    {
        Project::findOrFail($project_id);
        return view('issues.create', compact('project_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, int $project_id)
    {
        Project::findOrFail($project_id);

        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:65535',
            'status' => 'required|string|in:open,closed',
        ]);

        $validated['project_id'] = $project_id; // add the id to the object

        Issue::create($validated);

        return redirect()->route('project.show', $project_id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $issue = Issue::findOrFail($id);
        return view('issues.edit', compact('issue'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $issue = Issue::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|min:3|max:255',
            'description' => 'nullable|string|max:65535',
            'status' => 'required|in:open,closed'
        ]);

        $issue->update($validated);

        return redirect()->route('project.show', $issue->project_id)->with('success', 'The issue was updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $issue = Issue::findOrFail($id);
        $project_id = $issue->project_id;
        $issue->delete();

        return redirect()->route('project.show', $project_id)->with('success', 'The issue was deleted successfully.');
    }
}
