<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEducationRequest;
use App\Models\Education;
use App\Models\Resume;

class EducationController extends Controller
{
    public function store(StoreEducationRequest $request, Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->educations()->create($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Education record added successfully.');
    }

    public function update(StoreEducationRequest $request, Resume $resume, Education $education)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $education->update($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Education record updated successfully.');
    }

    public function destroy(Resume $resume, Education $education)
    {
        $education->delete();

        return redirect()->route('resumes.show', $resume)->with('success', 'Education record removed.');
    }
}
