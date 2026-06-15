@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Resume Details</h1>
                <p class="text-muted">Manage resume status and review user information.</p>
            </div>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.resumes.update', $resume) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PUT')
                    <select name="status" class="form-select">
                        @foreach(['draft','pending','approved','rejected'] as $status)
                            <option value="{{ $status }}" {{ $resume->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Update</button>
                </form>
                @if($resume->status !== 'approved')
                    <form action="{{ route('admin.resumes.update', $resume) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="approved">
                        <button class="btn btn-success">Approve</button>
                    </form>
                @endif
                @if($resume->status !== 'rejected')
                    <form action="{{ route('admin.resumes.update', $resume) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="rejected">
                        <button class="btn btn-warning">Reject</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm p-4 mb-4">
                    <h5 class="mb-3">Resume Information</h5>
                    <p><strong>Title:</strong> {{ $resume->title }}</p>
                    <p><strong>User:</strong> {{ $resume->user->name }} ({{ $resume->user->email }})</p>
                    <p><strong>Status:</strong> <span class="badge bg-secondary">{{ ucfirst($resume->status) }}</span></p>
                    <p><strong>Summary:</strong> {{ $resume->summary }}</p>
                </div>
                <div class="card shadow-sm p-4 mb-4">
                    <h5>Personal Information</h5>
                    @if($resume->personalInfo)
                        <p>{{ $resume->personalInfo->full_name }} | {{ $resume->personalInfo->job_title }}</p>
                    @else
                        <p class="text-muted">No personal information added.</p>
                    @endif
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm p-4 mb-4">
                    <h5>Analytics</h5>
                    <p><strong>Score:</strong> {{ $resume->score }}%</p>
                    <p><strong>Downloads:</strong> {{ $resume->download_count }}</p>
                    <p><strong>Approved At:</strong> {{ $resume->approved_at?->format('M d, Y') ?? 'Not approved' }}</p>
                </div>
                <div class="card shadow-sm p-4">
                    <form action="{{ route('admin.resumes.destroy', $resume) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger w-100">Delete Resume</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
