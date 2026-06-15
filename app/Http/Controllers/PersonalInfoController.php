<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePersonalInfoRequest;
use App\Models\PersonalInfo;
use App\Models\Resume;

class PersonalInfoController extends Controller
{
    public function store(StorePersonalInfoRequest $request, Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->personalInfo()->updateOrCreate([], $request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Personal information saved successfully.');
    }

    public function update(StorePersonalInfoRequest $request, Resume $resume, PersonalInfo $personalInfo)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $personalInfo->update($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Personal information updated successfully.');
    }

    public function destroy(Resume $resume, PersonalInfo $personalInfo)
    {
        $personalInfo->delete();

        return redirect()->route('resumes.show', $resume)->with('success', 'Personal information removed.');
    }
}
