<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use App\Models\Skill;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalResumes = Resume::count();
        $activeUsers = User::whereHas('resumes')->count();
        $pdfDownloads = Resume::sum('download_count');

        $monthlyUserGrowth = User::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $resumeCreationChart = Resume::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $skillsDistribution = Skill::selectRaw('name, COUNT(*) as total')
            ->groupBy('name')
            ->orderByDesc('total')
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalResumes',
            'activeUsers',
            'pdfDownloads',
            'monthlyUserGrowth',
            'resumeCreationChart',
            'skillsDistribution'
        ));
    }
}
