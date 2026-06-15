@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Resume Details</h1>
                <p class="text-muted">Manage sections for personal info, education, experience, skills, projects, and certificates.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('resumes.edit', $resume) }}" class="btn btn-outline-primary">Edit</a>
                <a href="{{ route('resumes.preview', $resume) }}" class="btn btn-primary">Preview</a>
                <a href="{{ route('resumes.download', $resume) }}" class="btn btn-success">Download PDF</a>
            </div>
        </div>

        {{-- AI tool actions --}}
        <div class="d-flex gap-2 mb-4">
            <button type="button" class="btn btn-outline-secondary" onclick="(async()=>{ const res = await resumeAI.summary('{{ route('ai.summary') }}', { skills: window.resumeData.skills, education: window.resumeData.education, experience: window.resumeData.experience, _token: document.querySelector('meta[name=\'csrf-token\']').content }); if(res.error) return alert(res.error); showAIResult('Resume Summary', res.summary || res.ai_summary || res);
            })()">Generate Summary</button>

            <button type="button" class="btn btn-outline-secondary" onclick="(async()=>{ const res = await resumeAI.recommend('{{ route('ai.recommendations') }}', { skills: window.resumeData.skills, experience: window.resumeData.experience, _token: document.querySelector('meta[name=\'csrf-token\']').content }); if(res.error) return alert(res.error); showAIResult('Skill Recommendations', res.recommendations || res.ai_recommendations || res);
            })()">Recommend Skills</button>

            <button type="button" class="btn btn-outline-secondary" onclick="(async()=>{ const res = await resumeAI.score('{{ route('ai.score') }}', { skills: window.resumeData.skills, educations: window.resumeData.education, experiences: window.resumeData.experience, _token: document.querySelector('meta[name=\'csrf-token\']').content }); if(res.error) return alert(res.error); showAIResult('Resume Score', 'Estimated score: ' + (res.score || res.resume_score || res));
            })()">Score Resume</button>
        </div>

        <script>
            window.resumeData = {
                skills: @json($resume->skills->pluck('name')->join(', ')),
                education: @json($resume->educations->map(fn($e) => $e->degree . ' at ' . $e->school . '\n' . $e->description)->join("\n\n")),
                experience: @json($resume->experiences->map(fn($ex) => $ex->role . ' at ' . $ex->company . '\n' . $ex->description)->join("\n\n"))
            };
        </script>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card shadow-sm p-4 mb-4">
                    <h5>{{ $resume->title }}</h5>
                    <p class="text-muted">{{ $resume->summary }}</p>
                    <div class="d-flex gap-3 flex-wrap mt-3">
                        <span class="badge bg-secondary">{{ ucfirst($resume->status) }}</span>
                        <span class="badge bg-info">Score {{ $resume->score }}%</span>
                        <span class="badge bg-light text-dark">Downloads {{ $resume->download_count }}</span>
                    </div>
                </div>

                <div class="card shadow-sm p-4 mb-4">
                    <h5>Personal Information</h5>
                    @if($resume->personalInfo)
                        <p>{{ $resume->personalInfo->full_name }} • {{ $resume->personalInfo->job_title }}</p>
                        <p>{{ $resume->personalInfo->email }} | {{ $resume->personalInfo->phone }}</p>
                        <p>{{ $resume->personalInfo->location }} • {{ $resume->personalInfo->website }}</p>
                        <p>{{ $resume->personalInfo->summary }}</p>
                    @else
                        <p class="text-muted">Add your personal information in the edit view.</p>
                    @endif
                </div>

                <div class="card shadow-sm p-4 mb-4">
                    <h5>Education</h5>
                    @forelse($resume->educations as $education)
                        <div class="mb-3">
                            <strong>{{ $education->degree }}</strong> at {{ $education->school }}<br>
                            <small class="text-muted">{{ $education->start_date }} - {{ $education->end_date }}</small>
                            <p>{{ $education->description }}</p>
                        </div>
                    @empty
                        <p class="text-muted">No education records yet.</p>
                    @endforelse
                </div>

                <div class="card shadow-sm p-4 mb-4">
                    <h5>Experience</h5>
                    @forelse($resume->experiences as $experience)
                        <div class="mb-3">
                            <strong>{{ $experience->role }}</strong> at {{ $experience->company }}<br>
                            <small class="text-muted">{{ $experience->start_date }} - {{ $experience->end_date }}</small>
                            <p>{{ $experience->description }}</p>
                        </div>
                    @empty
                        <p class="text-muted">No experience records yet.</p>
                    @endforelse
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card shadow-sm p-4 mb-4">
                    <h5>Skills</h5>
                    @if($resume->skills->isEmpty())
                        <p class="text-muted">No skills added yet.</p>
                    @else
                        @foreach($resume->skills as $skill)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span>{{ $skill->name }}</span>
                                <span class="badge bg-secondary">{{ $skill->proficiency }}</span>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div class="card shadow-sm p-4 mb-4">
                    <h5>Projects</h5>
                    @forelse($resume->projects as $project)
                        <div class="mb-3">
                            <strong>{{ $project->title }}</strong>
                            <p>{{ $project->description }}</p>
                            <a href="{{ $project->link }}" target="_blank">{{ $project->link }}</a>
                        </div>
                    @empty
                        <p class="text-muted">No project entries yet.</p>
                    @endforelse
                </div>

                <div class="card shadow-sm p-4 mb-4">
                    <h5>AI Assistant</h5>
                    <p class="text-muted small">Quick AI tools to improve your resume.</p>
                    <div class="d-grid gap-2">
                        <button class="btn btn-sm btn-outline-secondary" onclick="(async()=>{ const res = await resumeAI.summary('{{ route('ai.summary') }}', { skills: window.resumeData.skills, education: window.resumeData.education, experience: window.resumeData.experience, _token: document.querySelector('meta[name=\'csrf-token\']').content }); if(res.error) return alert(res.error); showAIResult('Resume Summary', res.summary || res.ai_summary || res); })()">Generate Summary</button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="(async()=>{ const res = await resumeAI.recommend('{{ route('ai.recommendations') }}', { skills: window.resumeData.skills, experience: window.resumeData.experience, _token: document.querySelector('meta[name=\'csrf-token\']').content }); if(res.error) return alert(res.error); showAIResult('Skill Recommendations', res.recommendations || res.ai_recommendations || res); })()">Recommend Skills</button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="(async()=>{ const res = await resumeAI.score('{{ route('ai.score') }}', { skills: window.resumeData.skills, educations: window.resumeData.education, experiences: window.resumeData.experience, _token: document.querySelector('meta[name=\'csrf-token\']').content }); if(res.error) return alert(res.error); showAIResult('Resume Score', 'Estimated score: ' + (res.score || res.resume_score || res)); })()">Score Resume</button>
                    </div>
                </div>

                <div class="card shadow-sm p-4 mb-4">
                    <h5>Certificates</h5>
                    @forelse($resume->certificates as $certificate)
                        <div class="mb-3">
                            <strong>{{ $certificate->name }}</strong>
                            <p>{{ $certificate->issuer }} • {{ $certificate->issue_date }}</p>
                        </div>
                    @empty
                        <p class="text-muted">No certificates added yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

    <!-- AI Modal -->
    <div class="modal fade" id="aiModal" tabindex="-1" aria-labelledby="aiModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">AI Result</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" style="white-space:pre-wrap;">
            Loading...
          </div>
        </div>
      </div>
    </div>

    </div>
@endsection
