<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $coreSubjects = [
            [
                'name' => 'Effective Communication',
                'cluster' => 'All',
                'subject_type' => 'Core',
                'Grade_Level' => 'Grade 11',
                'Semester' => '1st Semester',
                'School_Year' => null,
                'description' => 'Develops students’ oral and written communication skills',
                'StrandID' => null,
            ],
            [
                'name' => 'Life Skills',
                'cluster' => 'All',
                'subject_type' => 'Core',
                'Grade_Level' => 'Grade 11',
                'Semester' => '1st Semester',
                'School_Year' => null,
                'description' => 'Focuses on personal development and social responsibility',
                'StrandID' => null,
            ],
            [
                'name' => 'General Mathematics',
                'cluster' => 'All',
                'subject_type' => 'Core',
                'Grade_Level' => 'Grade 11',
                'Semester' => '1st Semester',
                'School_Year' => null,
                'description' => 'Covers foundational mathematical concepts for SHS',
                'StrandID' => null,
            ],
            [
                'name' => 'General Science',
                'cluster' => 'All',
                'subject_type' => 'Core',
                'Grade_Level' => 'Grade 11',
                'Semester' => '1st Semester',
                'School_Year' => null,
                'description' => 'Introduces basic concepts of science in everyday life',
                'StrandID' => null,
            ],
            [
                'name' => 'Study of Philippine History and Society',
                'cluster' => 'All',
                'subject_type' => 'Core',
                'Grade_Level' => 'Grade 11',
                'Semester' => '1st Semester',
                'School_Year' => null,
                'description' => 'Covers Philippine history and its social, cultural, and political context',
                'StrandID' => null,
            ],
        ];

        foreach ($coreSubjects as $subject) {
            Subject::create($subject);
        }

        $this->command->info('  Core SHS subjects seeded successfully.');
    }
}
