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
            ],
            [
                'name' => 'Life Skills',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Focuses on personal development and social responsibility',
                'StrandID' => null,
            ],
            [
                'name' => 'General Mathematics',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Covers foundational mathematical concepts for SHS',
                'StrandID' => null,
            ],
            [
                'name' => 'General Science',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Introduces basic concepts of science in everyday life',
                'StrandID' => null,
            ],
            [
                'name' => 'Study of Philippine History and Society',
                'subject_type' => 'Core',
                'Grade_Level' => 'Both',
                'Semester' => 'Both',
                'description' => 'Covers Philippine history and its social, cultural, and political context',
                'StrandID' => null,
            ],
        ];

        // elective subjects
        // 2 per year, meaning 4 per strand
        $electiveSubjects = [
            // STEM electives.
            [
                'name' => 'Advanced Mathematics 1',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Advanced topics in mathematics including complex analysis and abstract algebra',
                'StrandID' => Strand::where('Strand_Name', 'STEM')->first()->StrandID,
            ],
            [
                'name' => 'Advanced Mathematics 2',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Continuation of Advanced Mathematics 1 with focus on differential equations and numerical methods',
                'StrandID' => Strand::where('Strand_Name', 'STEM')->first()->StrandID,
            ],
            [
                'name' => 'Pre-Calculus 1',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Introduction to functions, equations, and mathematical concepts required for calculus, including algebraic, exponential, and logarithmic functions',
                'StrandID' => Strand::where('Strand_Name', 'STEM')->first()->StrandID,
            ],
            [
                'name' => 'Pre-Calculus 2',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Continuation of Pre-Calculus 1, covering trigonometric functions, analytic geometry, and introduction to limits as preparation for calculus',
                'StrandID' => Strand::where('Strand_Name', 'STEM')->first()->StrandID,
            ],

            // ABM
            [
                'name' => 'Basic Accounting',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Fundamentals of accounting principles, financial statements, and bookkeeping practices for businesses',
                'StrandID' => Strand::where('Strand_Name', 'ABM')->first()->StrandID,
            ],
            [
                'name' => 'Entrepreneurship',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Introduction to business planning, market analysis, and developing entrepreneurial mindset for creating and managing small businesses',
                'StrandID' => Strand::where('Strand_Name', 'ABM')->first()->StrandID,
            ],
            [
                'name' => 'Contemporary Marketing and Business Economics',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Modern marketing strategies, digital marketing techniques, and economic principles applied to business environments',
                'StrandID' => Strand::where('Strand_Name', 'ABM')->first()->StrandID,
            ],
            [
                'name' => 'Business Finance and Income Taxation',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Financial management concepts, investment analysis, and principles of taxation for individuals and businesses',
                'StrandID' => Strand::where('Strand_Name', 'ABM')->first()->StrandID,
            ],

            // humms
            [
                'name' => 'Citizenship and Civic Engagement',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Study of citizenship rights and responsibilities, civic participation, and community engagement in democratic societies',
                'StrandID' => Strand::where('Strand_Name', 'HUMSS')->first()->StrandID,
            ],
            [
                'name' => 'Malikhaing Pagsulat',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Creative writing in Filipino, exploring various literary forms including poetry, fiction, and creative non-fiction',
                'StrandID' => Strand::where('Strand_Name', 'HUMSS')->first()->StrandID,
            ],
            [
                'name' => 'Leadership and Management in the Arts',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Principles of leadership and management applied to cultural and artistic organizations and productions',
                'StrandID' => Strand::where('Strand_Name', 'HUMSS')->first()->StrandID,
            ],
            [
                'name' => 'Philippine Politics and Governance',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Analysis of Philippine political institutions, governance structures, and policy-making processes',
                'StrandID' => Strand::where('Strand_Name', 'HUMSS')->first()->StrandID,
            ],

            // GAS
            [
                'name' => 'Empowerment Technologies',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Information and communication technologies that enable individuals and communities to access information and express ideas',
                'StrandID' => Strand::where('Strand_Name', 'GAS')->first()->StrandID,
            ],
            [
                'name' => 'Introduction to Human Movement',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Study of human biomechanics, kinesiology, and movement principles for sports, fitness, and physical activities',
                'StrandID' => Strand::where('Strand_Name', 'GAS')->first()->StrandID,
            ],
            [
                'name' => 'The Social Sciences in Theory and Practice',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Overview of social science disciplines and methodologies with applications to contemporary social issues',
                'StrandID' => Strand::where('Strand_Name', 'GAS')->first()->StrandID,
            ],
            [
                'name' => 'Safety and First Aid',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Basic safety procedures, emergency response, and first aid techniques for various situations',
                'StrandID' => Strand::where('Strand_Name', 'GAS')->first()->StrandID,
            ],

            // HE
            [
                'name' => 'Food Processing',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Techniques and principles of food preservation, packaging, and product development in food manufacturing',
                'StrandID' => Strand::where('Strand_Name', 'HE')->first()->StrandID,
            ],
            [
                'name' => 'Garments and Artisanry',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Skills in textile selection, garment construction, and traditional craft techniques for creating apparel and decorative items',
                'StrandID' => Strand::where('Strand_Name', 'HE')->first()->StrandID,
            ],
            [
                'name' => 'Handicraft: Weaving',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Traditional and contemporary weaving techniques, pattern design, and production of woven products',
                'StrandID' => Strand::where('Strand_Name', 'HE')->first()->StrandID,
            ],
            [
                'name' => 'Aquaculture',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Principles and practices of fish and aquatic organism cultivation, water quality management, and sustainable aquaculture systems',
                'StrandID' => Strand::where('Strand_Name', 'HE')->first()->StrandID,
            ],

            // ICT
            [
                'name' => 'Animation',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Principles of 2D and 3D animation, character design, storyboarding, and animation software techniques',
                'StrandID' => Strand::where('Strand_Name', 'ICT')->first()->StrandID,
            ],
            [
                'name' => 'Computer Programming (Java)',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 11',
                'Semester' => 'Both',
                'description' => 'Fundamentals of Java programming language, object-oriented concepts, and application development',
                'StrandID' => Strand::where('Strand_Name', 'ICT')->first()->StrandID,
            ],
            [
                'name' => 'Visual Graphic Design',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Principles of visual communication, digital illustration, layout design, and industry-standard graphic design software',
                'StrandID' => Strand::where('Strand_Name', 'ICT')->first()->StrandID,
            ],
            [
                'name' => 'Broadband Installation',
                'subject_type' => 'Elective',
                'Grade_Level' => 'Grade 12',
                'Semester' => 'Both',
                'description' => 'Technical skills for installing, maintaining, and troubleshooting broadband networks and equipment',
                'StrandID' => Strand::where('Strand_Name', 'ICT')->first()->StrandID,
            ],
        ];

        foreach ($coreSubjects as $subject) {
            Subject::create($subject);
        }

        foreach ($electiveSubjects as $subject) {
            Subject::create($subject);
        }

        $this->command->info('  Core and Elective SHS subjects seeded successfully.');
    }
}
