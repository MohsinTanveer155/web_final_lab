<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSkillRequest;
use App\Models\Resume;
use App\Models\Skill;

class SkillController extends Controller
{
    public function store(StoreSkillRequest $request, Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->skills()->create($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Skill added successfully.');
    }

    public function update(StoreSkillRequest $request, Resume $resume, Skill $skill)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $skill->update($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Skill updated successfully.');
    }

    public function destroy(Resume $resume, Skill $skill)
    {
        $skill->delete();

        return redirect()->route('resumes.show', $resume)->with('success', 'Skill removed from resume.');
    }
}
