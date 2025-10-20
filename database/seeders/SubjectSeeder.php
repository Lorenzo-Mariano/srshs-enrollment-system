<?php

namespace Database\Seeders;

use App\Models\Strand;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $coreSubjects = [
            [
                'name' => 'Effective Communication',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Develops students’ oral and written communication skills',
                'StrandID' => null,
                'preferred_room_type' => 'Classroom',
            ],
            [
                'name' => 'Life Skills',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Focuses on personal development and social responsibility',
                'StrandID' => null,
                'preferred_room_type' => 'Classroom',
            ],
            [
                'name' => 'General Mathematics',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Covers foundational mathematical concepts for SHS',
                'StrandID' => null,
                'preferred_room_type' => 'Classroom',
            ],
            [
                'name' => 'General Science',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Introduces basic concepts of science in everyday life',
                'StrandID' => null,
                'preferred_room_type' => 'Classroom',
            ],
            [
                'name' => 'Study of Philippine History and Society',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Covers Philippine history and its social, cultural, and political context',
                'StrandID' => null,
                'preferred_room_type' => 'Classroom',
            ],
        ];

        $electiveSubjects = [
            // STEM
            [
                'name' => 'Advanced Mathematics 1',
                'description' => 'Advanced topics in mathematics including complex analysis and abstract algebra',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'STEM',
            ],
            [
                'name' => 'Advanced Mathematics 2',
                'description' => 'Continuation of Advanced Mathematics 1 focusing on differential equations',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'STEM',
            ],
            [
                'name' => 'Pre-Calculus 1',
                'description' => 'Introduction to functions and mathematical concepts required for calculus',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'STEM',
            ],
            [
                'name' => 'Pre-Calculus 2',
                'description' => 'Covers trigonometric functions, analytic geometry, and introduction to limits',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'STEM',
            ],

            // ABM
            [
                'name' => 'Basic Accounting',
                'description' => 'Fundamentals of accounting principles and bookkeeping practices',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'ABM',
            ],
            [
                'name' => 'Entrepreneurship',
                'description' => 'Introduction to business planning and market analysis',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'ABM',
            ],
            [
                'name' => 'Contemporary Marketing and Business Economics',
                'description' => 'Modern marketing strategies and business economics',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'ABM',
            ],
            [
                'name' => 'Business Finance and Income Taxation',
                'description' => 'Financial management and principles of taxation',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'ABM',
            ],

            // HUMSS
            [
                'name' => 'Citizenship and Civic Engagement',
                'description' => 'Study of citizenship rights and community engagement',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'HUMSS',
            ],
            [
                'name' => 'Malikhaing Pagsulat',
                'description' => 'Creative writing in Filipino',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'HUMSS',
            ],
            [
                'name' => 'Leadership and Management in the Arts',
                'description' => 'Leadership and management in artistic and cultural contexts',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'HUMSS',
            ],
            [
                'name' => 'Philippine Politics and Governance',
                'description' => 'Analysis of Philippine political institutions and governance',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'HUMSS',
            ],

            // GAS
            [
                'name' => 'Empowerment Technologies',
                'description' => 'ICT tools for communication and information sharing',
                'preferred_room_type' => 'Computer Lab',
                'Strand' => 'GAS',
            ],
            [
                'name' => 'Introduction to Human Movement',
                'description' => 'Study of biomechanics and kinesiology',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'GAS',
            ],
            [
                'name' => 'The Social Sciences in Theory and Practice',
                'description' => 'Overview of social science disciplines and methods',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'GAS',
            ],
            [
                'name' => 'Safety and First Aid',
                'description' => 'Emergency response and first aid techniques',
                'preferred_room_type' => 'Science Lab',
                'Strand' => 'GAS',
            ],

            // HE
            [
                'name' => 'Food Processing',
                'description' => 'Techniques of food preservation and packaging',
                'preferred_room_type' => 'Cookery Lab',
                'Strand' => 'HE',
            ],
            [
                'name' => 'Garments and Artisanry',
                'description' => 'Textile selection and garment construction',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'HE',
            ],
            [
                'name' => 'Handicraft: Weaving',
                'description' => 'Traditional and modern weaving techniques',
                'preferred_room_type' => 'Classroom',
                'Strand' => 'HE',
            ],
            [
                'name' => 'Aquaculture',
                'description' => 'Cultivation of aquatic organisms and water management',
                'preferred_room_type' => 'Science Lab',
                'Strand' => 'HE',
            ],

            // ICT
            [
                'name' => 'Animation',
                'description' => '2D and 3D animation, character design, and storyboarding',
                'preferred_room_type' => 'Computer Lab',
                'Strand' => 'ICT',
            ],
            [
                'name' => 'Computer Programming (Java)',
                'description' => 'Fundamentals of Java programming and object-oriented concepts',
                'preferred_room_type' => 'Computer Lab',
                'Strand' => 'ICT',
            ],
            [
                'name' => 'Visual Graphic Design',
                'description' => 'Digital illustration and layout design',
                'preferred_room_type' => 'Computer Lab',
                'Strand' => 'ICT',
            ],
            [
                'name' => 'Broadband Installation',
                'description' => 'Installation and maintenance of broadband networks',
                'preferred_room_type' => 'Computer Lab',
                'Strand' => 'ICT',
            ],
        ];

        // Insert core subjects
        foreach ($coreSubjects as $subject) {
            Subject::create($subject);
        }

        // Insert elective subjects
        foreach (['STEM', 'ABM', 'HUMSS', 'GAS', 'HE', 'ICT'] as $strandName) {
            $strand = Strand::where('Strand_Name', $strandName)->first();
            if (! $strand) {
                continue;
            }

            // Filter electives for this strand
            $strandElectives = array_filter($electiveSubjects, fn ($sub) => $sub['Strand'] === $strandName);

            $grade11Count = 0;
            $grade12Count = 0;

            foreach ($strandElectives as $subject) {
                // Assign grade level
                if ($grade11Count < 2) {
                    $gradeLevel = 'Grade 11';
                    $grade11Count++;
                } else {
                    $gradeLevel = 'Grade 12';
                    $grade12Count++;
                }

                Subject::create([
                    'name' => $subject['name'],
                    'description' => $subject['description'],
                    'subject_type' => 'Elective',
                    'Grade_Level' => $gradeLevel,
                    'Semester' => 'Both',
                    'StrandID' => $strand->StrandID,
                    'preferred_room_type' => $subject['preferred_room_type'],
                ]);
            }
        }

        $this->command->info('  Subjects seeded successfully with preferred room types.');
    }
}
