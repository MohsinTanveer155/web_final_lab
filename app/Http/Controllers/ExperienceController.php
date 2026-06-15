<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExperienceRequest;
use App\Models\Experience;
use App\Models\Resume;

class ExperienceController extends Controller
{
    public function store(StoreExperienceRequest $request, Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->experiences()->create($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Experience record added successfully.');
    }

    public function update(StoreExperienceRequest $request, Resume $resume, Experience $experience)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $experience->update($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Experience record updated successfully.');
    }

    public function destroy(Resume $resume, Experience $experience)
    {
        $experience->delete();

        return redirect()->route('resumes.show', $resume)->with('success', 'Experience record removed.');
    }
}
