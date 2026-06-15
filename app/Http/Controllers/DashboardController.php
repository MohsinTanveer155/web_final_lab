<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $resumes = $user->resumes()->with('skills')->latest()->get();

        $monthlyResumeChart = $resumes->groupBy(fn ($resume) => $resume->created_at->format('M'))->map->count();
        $skillsDistribution = $resumes->flatMap->skills->groupBy('name')->map->count();

        return view('dashboard', [
            'resumes' => $resumes,
            'totalResumes' => $resumes->count(),
            'approved' => $resumes->where('status', 'approved')->count(),
            'pending' => $resumes->where('status', 'pending')->count(),
            'scoreAverage' => (int) $resumes->avg('score'),
            'monthlyResumeChart' => $monthlyResumeChart,
            'skillsDistribution' => $skillsDistribution,
        ]);
    }
}
