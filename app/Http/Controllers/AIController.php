<?php

namespace App\Http\Controllers;

use App\Services\GeminiService;
use Illuminate\Http\Request;

class AIController extends Controller
{
    public function summary(Request $request, GeminiService $gemini)
    {
        $data = $request->validate([
            'skills' => ['nullable', 'string'],
            'education' => ['nullable', 'string'],
            'experience' => ['nullable', 'string'],
        ]);

        $summary = $gemini->generateResumeSummary($data['skills'] ?? '', $data['education'] ?? '', $data['experience'] ?? '');

        if ($request->wantsJson()) {
            return response()->json(['summary' => $summary]);
        }

        return back()->with('ai_summary', $summary);
    }

    public function recommendSkills(Request $request, GeminiService $gemini)
    {
        $data = $request->validate([
            'skills' => ['nullable', 'string'],
            'experience' => ['nullable', 'string'],
        ]);

        $recommendations = $gemini->generateSkillRecommendations($data['skills'] ?? '', $data['experience'] ?? '');

        if ($request->wantsJson()) {
            return response()->json(['recommendations' => $recommendations]);
        }

        return back()->with('ai_recommendations', $recommendations);
    }

    public function score(Request $request)
    {
        $data = $request->validate([
            'skills' => ['nullable', 'string'],
            'educations' => ['nullable', 'string'],
            'experiences' => ['nullable', 'string'],
        ]);

        $skillCount = str_word_count($data['skills'] ?? '');
        $educationScore = ! empty($data['educations']) ? 25 : 0;
        $experienceScore = ! empty($data['experiences']) ? 35 : 0;
        $calculatedScore = min(100, 20 + ($skillCount * 2) + $educationScore + $experienceScore);

        if ($request->wantsJson()) {
            return response()->json(['score' => $calculatedScore]);
        }

        return back()->with(['resume_score' => $calculatedScore]);
    }
}
