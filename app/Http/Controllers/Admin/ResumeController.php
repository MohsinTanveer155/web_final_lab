<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resume;

class ResumeController extends Controller
{
    public function index()
    {
        $resumes = Resume::with('user')->latest()->get();

        return view('admin.resumes.index', compact('resumes'));
    }

    public function show(Resume $resume)
    {
        $resume->load(['user', 'personalInfo', 'educations', 'experiences', 'skills', 'projects', 'certificates']);

        return view('admin.resumes.show', compact('resume'));
    }

    public function update(Resume $resume)
    {
        $data = request()->validate([
            'status' => ['required', 'in:draft,pending,approved,rejected'],
        ]);

        $resume->update([
            'status' => $data['status'],
            'approved_at' => $data['status'] === 'approved' ? now() : null,
        ]);

        return redirect()->route('admin.resumes.index')->with('success', 'Resume status updated successfully.');
    }

    public function destroy(Resume $resume)
    {
        $resume->delete();

        return redirect()->route('admin.resumes.index')->with('success', 'Resume deleted successfully.');
    }
}
