<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCertificateRequest;
use App\Models\Certificate;
use App\Models\Resume;

class CertificateController extends Controller
{
    public function store(StoreCertificateRequest $request, Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->certificates()->create($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Certificate added successfully.');
    }

    public function update(StoreCertificateRequest $request, Resume $resume, Certificate $certificate)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $certificate->update($request->validated());

        return redirect()->route('resumes.show', $resume)->with('success', 'Certificate updated successfully.');
    }

    public function destroy(Resume $resume, Certificate $certificate)
    {
        $certificate->delete();

        return redirect()->route('resumes.show', $resume)->with('success', 'Certificate removed successfully.');
    }
}
