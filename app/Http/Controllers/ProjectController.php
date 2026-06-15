<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use App\Models\Resume;

class ProjectController extends Controller
{
    public function store(StoreProjectRequest $request, Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->projects()->create($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Project added successfully.');
    }

    public function update(StoreProjectRequest $request, Resume $resume, Project $project)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $project->update($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Project updated successfully.');
    }

    public function destroy(Resume $resume, Project $project)
    {
        $project->delete();

        return redirect()->route('resumes.show', $resume)->with('success', 'Project removed successfully.');
    }
}
