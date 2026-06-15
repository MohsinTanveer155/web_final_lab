<?php

use App\Http\Controllers\AIController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\PersonalInfoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ResumeController as AdminResumeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('resumes', ResumeController::class);
    Route::get('resumes/{resume}/preview', [ResumeController::class, 'preview'])->name('resumes.preview');
    Route::get('resumes/{resume}/download', [ResumeController::class, 'download'])->name('resumes.download');

    Route::post('ai/summary', [AIController::class, 'summary'])->name('ai.summary');
    Route::post('ai/recommendations', [AIController::class, 'recommendSkills'])->name('ai.recommendations');
    Route::post('ai/score', [AIController::class, 'score'])->name('ai.score');

    Route::post('resumes/{resume}/personal-info', [PersonalInfoController::class, 'store'])->name('resumes.personal-info.store');
    Route::put('resumes/{resume}/personal-info/{personalInfo}', [PersonalInfoController::class, 'update'])->name('resumes.personal-info.update');
    Route::delete('resumes/{resume}/personal-info/{personalInfo}', [PersonalInfoController::class, 'destroy'])->name('resumes.personal-info.destroy');

    Route::post('resumes/{resume}/educations', [EducationController::class, 'store'])->name('resumes.educations.store');
    Route::put('resumes/{resume}/educations/{education}', [EducationController::class, 'update'])->name('resumes.educations.update');
    Route::delete('resumes/{resume}/educations/{education}', [EducationController::class, 'destroy'])->name('resumes.educations.destroy');

    Route::post('resumes/{resume}/experiences', [ExperienceController::class, 'store'])->name('resumes.experiences.store');
    Route::put('resumes/{resume}/experiences/{experience}', [ExperienceController::class, 'update'])->name('resumes.experiences.update');
    Route::delete('resumes/{resume}/experiences/{experience}', [ExperienceController::class, 'destroy'])->name('resumes.experiences.destroy');

    Route::post('resumes/{resume}/skills', [SkillController::class, 'store'])->name('resumes.skills.store');
    Route::put('resumes/{resume}/skills/{skill}', [SkillController::class, 'update'])->name('resumes.skills.update');
    Route::delete('resumes/{resume}/skills/{skill}', [SkillController::class, 'destroy'])->name('resumes.skills.destroy');

    Route::post('resumes/{resume}/projects', [ProjectController::class, 'store'])->name('resumes.projects.store');
    Route::put('resumes/{resume}/projects/{project}', [ProjectController::class, 'update'])->name('resumes.projects.update');
    Route::delete('resumes/{resume}/projects/{project}', [ProjectController::class, 'destroy'])->name('resumes.projects.destroy');

    Route::post('resumes/{resume}/certificates', [CertificateController::class, 'store'])->name('resumes.certificates.store');
    Route::put('resumes/{resume}/certificates/{certificate}', [CertificateController::class, 'update'])->name('resumes.certificates.update');
    Route::delete('resumes/{resume}/certificates/{certificate}', [CertificateController::class, 'destroy'])->name('resumes.certificates.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('users', AdminUserController::class)->only(['index', 'destroy']);
    Route::resource('resumes', AdminResumeController::class)->only(['index', 'show', 'update', 'destroy']);
});

require __DIR__.'/auth.php';
