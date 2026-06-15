@extends('layouts.app')

@section('content')
  <div class="mb-6">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-extrabold">Welcome back, {{ auth()->user()->name }} 👋</h1>
        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">Overview of your AI-powered resumes and insights</p>
      </div>
      <div class="flex items-center gap-3">
        <a href="{{ route('resumes.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:opacity-95">Create resume</a>
        <a href="{{ route('resumes.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-200 dark:border-gray-700 rounded-lg">All resumes</a>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 mb-6">
    <x-stat-card :title="'Total Resumes'" :value="$totalResumes" :subtitle="'All time'" :icon="'📄'" />
    <x-stat-card :title="'Approved'" :value="$approved" :subtitle="'Verified by team'" :icon="'✅'" />
    <x-stat-card :title="'Pending'" :value="$pending" :subtitle="'Needing review'" :icon="'⏳'" />
    <x-stat-card :title="'AI Score'" :value="$scoreAverage" :subtitle="'Average'" :icon="'📊'" />
    <x-stat-card :title="'Downloads'" :value="$downloadCount ?? 0" :subtitle="'PDFs'" :icon="'⬇️'" />
    <x-stat-card :title="'Profile'" :value="($profileCompletion ?? 60) . '%'" :subtitle="'Completion'" :icon="'👤'" />
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl p-4 shadow-soft-lg">
      <div class="flex items-center justify-between mb-4">
        <h4 class="font-semibold">Resume Trends</h4>
        <div class="text-sm text-gray-500 dark:text-gray-400">Monthly activity</div>
      </div>
      <canvas id="resumeChart" height="160"></canvas>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-soft-lg">
      <h4 class="font-semibold mb-3">AI Recommendations</h4>
      <div class="text-sm text-gray-600 dark:text-gray-300">Personalized suggestions to improve your resumes.</div>
      <div class="mt-4">
        @if(session('ai_summary'))
          <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">{{ session('ai_summary') }}</div>
        @else
          <div class="text-sm text-gray-500 dark:text-gray-400">No recommendations yet. Use AI Builder to generate insights.</div>
        @endif
      </div>
    </div>
  </div>

  <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-soft-lg">
    <div class="flex items-center justify-between mb-3">
      <h4 class="font-semibold">Recent Resumes</h4>
      <a href="{{ route('resumes.index') }}" class="text-sm text-gray-500 dark:text-gray-400">View all</a>
    </div>

    <div class="space-y-3">
      @forelse($resumes as $resume)
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-3">
            <div class="w-12 h-16 bg-gray-100 dark:bg-gray-700 rounded-md overflow-hidden flex items-center justify-center text-sm text-gray-500">PDF</div>
            <div>
              <div class="font-medium">{{ $resume->title }}</div>
              <div class="text-xs text-gray-500 dark:text-gray-400">Updated {{ $resume->updated_at->diffForHumans() }}</div>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <div class="text-sm font-semibold">{{ $resume->score }}%</div>
            <a href="{{ route('resumes.show', $resume) }}" class="inline-flex items-center px-3 py-1 bg-indigo-50 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-200 rounded">Open</a>
          </div>
        </div>
      @empty
        <div class="text-sm text-gray-500 dark:text-gray-400">No resumes yet. Create your first AI-powered resume.</div>
      @endforelse
    </div>
  </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('.stat-value').forEach(el=>{
    const target = Number(el.getAttribute('data-target') || 0);
    let count = 0;
    const duration = 900;
    const step = Math.ceil(target / (duration / 16));
    const id = setInterval(()=>{
      count += step;
      if(count >= target){ el.textContent = target; clearInterval(id); }
      else el.textContent = count;
    },16);
  });

  const resumeChart = document.getElementById('resumeChart');
  if (resumeChart) {
    new Chart(resumeChart, {
      type: 'line',
      data: {
        labels: {!! json_encode($monthlyResumeChart->keys()->toArray()) !!},
        datasets: [{
          label: 'Resumes Created',
          backgroundColor: 'rgba(59,130,246,0.12)',
          borderColor: '#2563EB',
          fill: true,
          tension: 0.35,
          data: {!! json_encode($monthlyResumeChart->values()->toArray()) !!},
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero:true } }
      }
    });
  }
});
</script>
@endpush
