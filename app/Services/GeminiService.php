<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    public function generateResumeSummary(string $skills, string $education, string $experience): string
    {
        $prompt = sprintf(
            "Write a polished resume summary for a professional candidate with the following skills: %s. Education details: %s. Experience summary: %s.",
            $skills,
            $education,
            $experience
        );

        return $this->generateText($prompt);
    }

    public function generateSkillRecommendations(string $skills, string $experience): string
    {
        $prompt = sprintf(
            "Review these skills: %s and work experience: %s. Provide a professional set of recommended skills and certifications to improve the candidate's resume.",
            $skills,
            $experience
        );

        return $this->generateText($prompt);
    }

    protected function generateText(string $prompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer '.config('services.gemini.key'),
            'Content-Type' => 'application/json',
        ])->post(config('services.gemini.endpoint'), [
            'prompt' => $prompt,
            'max_output_tokens' => 250,
            'temperature' => 0.3,
        ]);

        if (! $response->successful()) {
            return 'Gemini API unavailable. Please check your API key and service configuration.';
        }

        return data_get($response->json(), 'candidates.0.output', $response->body());
    }
}
