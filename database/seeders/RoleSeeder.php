<?php

namespace Database\Seeders;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $user = User::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        $resume = Resume::create([
            'user_id' => $user->id,
            'title' => 'Senior AI Product Manager',
            'summary' => 'Accomplished product leader with experience building high-growth AI products for enterprise and startup teams.',
            'status' => 'pending',
            'score' => 84,
            'download_count' => 5,
        ]);

        $resume->personalInfo()->create([
            'full_name' => 'Jane Doe',
            'job_title' => 'AI Product Manager',
            'email' => 'jane@example.com',
            'phone' => '+1 555-0100',
            'location' => 'San Francisco, CA',
            'website' => 'https://janedoe.ai',
            'summary' => 'Strategic product leader with a track record of building AI-driven solutions that improve customer outcomes and accelerate growth.',
        ]);

        $resume->educations()->create([
            'school' => 'Stanford University',
            'degree' => 'M.S. Artificial Intelligence',
            'field_of_study' => 'Machine Learning',
            'start_date' => '2019',
            'end_date' => '2021',
            'description' => 'Specialized in applied AI, predictive analytics, and natural language processing.',
        ]);

        $resume->experiences()->create([
            'company' => 'Quantum Labs',
            'role' => 'AI Product Manager',
            'start_date' => '2022',
            'end_date' => 'Present',
            'description' => 'Leading cross-functional teams to deliver AI-powered recommendation systems and automated insights for enterprise clients.',
        ]);

        collect([
            ['name' => 'AI Strategy', 'proficiency' => 'Expert'],
            ['name' => 'Machine Learning', 'proficiency' => 'Advanced'],
            ['name' => 'Data Analytics', 'proficiency' => 'Advanced'],
        ])->each(fn($skill) => $resume->skills()->create($skill));

        $resume->projects()->createMany([
            ['title' => 'Recommendation Engine', 'role' => 'Product Lead', 'link' => 'https://example.com/project', 'description' => 'Built an AI recommendation pipeline that increased conversions by 18%.'],
            ['title' => 'Automated Insights Dashboard', 'role' => 'Project Manager', 'link' => 'https://example.com/dashboard', 'description' => 'Delivered a real-time analytics dashboard for business users.'],
        ]);

        $resume->certificates()->createMany([
            ['name' => 'Google Cloud AI', 'issuer' => 'Google', 'issue_date' => '2024', 'description' => 'Professional machine learning certification.'],
        ]);
    }
}
