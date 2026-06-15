<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreResumeRequest;
use App\Http\Requests\UpdateResumeRequest;
use App\Models\Resume;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ResumeController extends Controller
{
    public function index()
    {
        $resumes = auth()->user()->resumes()->latest()->get();

        return view('resumes.index', compact('resumes')); 
    }

    public function create()
    {
        return view('resumes.create');
    }

    public function store(StoreResumeRequest $request)
    {
        auth()->user()->resumes()->create($request->validated());

        return redirect()->route('resumes.index')->with('success', 'Resume created successfully.');
    }

    public function show(Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->load(['personalInfo', 'educations', 'experiences', 'skills', 'projects', 'certificates']);

        return view('resumes.show', compact('resume'));
    }

    public function edit(Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        return view('resumes.edit', compact('resume'));
    }

    public function update(UpdateResumeRequest $request, Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->update($request->validated());

        return redirect()->route('resumes.index')->with('success', 'Resume updated successfully.');
    }

    public function destroy(Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->delete();

        return redirect()->route('resumes.index')->with('success', 'Resume deleted successfully.');
    }

    public function preview(Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->load(['personalInfo', 'educations', 'experiences', 'skills', 'projects', 'certificates']);

        return view('resumes.preview', compact('resume'));
    }

    public function download(Resume $resume)
    {
        abort_unless($resume->user_id === auth()->id(), 403);

        $resume->increment('download_count');

        $pdf = Pdf::loadView('resumes.preview', compact('resume'));

        return $pdf->download(Str::slug($resume->title ?: 'resume', '-') . '.pdf');
    }
}
