@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Edit Resume</h1>
                <p class="text-muted">Update your resume title and summary.</p>
            </div>
            <a href="{{ route('resumes.index') }}" class="btn btn-outline-secondary">Back to Resumes</a>
        </div>

        <div class="card shadow-sm p-4">
            <form action="{{ route('resumes.update', $resume) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Resume Title</label>
                    <input type="text" class="form-control" name="title" value="{{ old('title', $resume->title) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Professional Summary</label>
                    <textarea class="form-control" name="summary" rows="4">{{ old('summary', $resume->summary) }}</textarea>
                </div>
                <button class="btn btn-primary">Update Resume</button>
            </form>
        </div>
    </div>
@endsection
