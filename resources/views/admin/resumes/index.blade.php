@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Resume Approvals</h1>
                <p class="text-muted">Approve, reject, or delete resumes submitted by users.</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th>Title</th>
                            <th>User</th>
                            <th>Status</th>
                            <th>Downloads</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resumes as $resume)
                            <tr>
                                <td>{{ $resume->title }}</td>
                                <td>{{ $resume->user->name }}</td>
                                <td><span class="badge bg-{{ $resume->status === 'approved' ? 'success' : ($resume->status === 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($resume->status) }}</span></td>
                                <td>{{ $resume->download_count }}</td>
                                <td>{{ $resume->created_at->format('M d, Y') }}</td>
                                <td class="text-end">
                                    <div class="btn-group" role="group" aria-label="Actions">
                                        <a href="{{ route('admin.resumes.show', $resume) }}" class="btn btn-sm btn-outline-primary">View</a>
                                        @if($resume->status !== 'approved')
                                            <form action="{{ route('admin.resumes.update', $resume) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                            </form>
                                        @endif
                                        @if($resume->status !== 'rejected')
                                            <form action="{{ route('admin.resumes.update', $resume) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="btn btn-sm btn-warning">Reject</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
