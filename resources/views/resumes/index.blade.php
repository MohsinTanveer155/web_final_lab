@extends('layouts.app')

@section('content')
  <div class="flex items-center justify-between mb-6">
    <div>
      <h1 class="text-2xl font-bold">My Resumes</h1>
      <p class="text-sm text-muted">Manage drafts, AI suggestions, and exports.</p>
    </div>
    <div class="flex items-center gap-3">
      <a href="{{ route('resumes.create') }}" class="btn-primary">Create resume</a>
      <a href="#" class="btn-secondary">Templates</a>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($resumes as $resume)
      <div class="card-modern flex flex-col" data-aos="fade-up">
        <div class="flex items-start justify-between gap-3">
          <div class="w-20 h-28 bg-gray-50 rounded-md flex items-center justify-center text-sm text-gray-500">Preview</div>
          <div class="flex-1">
            <div class="flex items-center justify-between">
              <h3 class="font-semibold">{{ $resume->title }}</h3>
              <div class="text-sm font-semibold">{{ $resume->score }}%</div>
            </div>
            <div class="mt-2 text-xs text-muted">Updated {{ $resume->updated_at->diffForHumans() }}</div>
            <div class="mt-3 flex items-center gap-2">
              @if($resume->status === 'approved')
                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">Approved</span>
              @elseif($resume->status === 'pending')
                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Pending</span>
              @else
                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">{{ ucfirst($resume->status) }}</span>
              @endif
            </div>
          </div>
        </div>

        <div class="mt-4 flex items-center justify-between">
          <div class="flex items-center gap-2">
            <a href="{{ route('resumes.show', $resume) }}" class="text-sm text-muted">Details</a>
            <a href="{{ route('resumes.preview', $resume) }}" class="btn-secondary">Preview</a>
          </div>
          <div class="flex items-center gap-2">
            <a href="{{ route('resumes.download', $resume) }}" class="text-sm text-muted">Download</a>
            <form action="{{ route('resumes.destroy', $resume) }}" method="POST" onsubmit="return confirm('Delete resume?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="text-sm text-red-600">Delete</button>
            </form>
          </div>
        </div>
      </div>
    @empty
      <div class="col-span-3 card-modern text-center p-10">
        <h3 class="text-lg font-semibold">No resumes yet</h3>
        <p class="text-sm text-muted mt-2">Create your first AI-powered resume to get started.</p>
        <a href="{{ route('resumes.create') }}" class="mt-4 inline-block btn-primary">Create resume</a>
      </div>
    @endforelse
  </div>
@endsection
