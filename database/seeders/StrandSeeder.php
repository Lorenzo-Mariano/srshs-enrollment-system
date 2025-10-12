<?php

namespace Database\Seeders;

use App\Models\Strand;
use Illuminate\Database\Seeder;

class StrandSeeder extends Seeder
{
    public function run()
    {
        $strands = [
            // Academic
            [
                'Strand_Name' => 'STEM',
                'description' => 'Science, Technology, Engineering and Mathematics',
                'cluster' => 'Academic',
            ],
            [
                'Strand_Name' => 'ABM',
                'description' => 'Accountancy, Business and Management',
                'cluster' => 'Academic',
            ],
            [
                'Strand_Name' => 'HUMSS',
                'description' => 'Humanities and Social Sciences',
                'cluster' => 'Academic',
            ],
            [
                'Strand_Name' => 'GAS',
                'description' => 'General Academic Strand',
                'cluster' => 'Academic',
            ],

            // TechPro clusters
            [
                'Strand_Name' => 'HE',
                'description' => 'Home Economics',
                'cluster' => 'TechPro',
            ],
            [
                'Strand_Name' => 'ICT',
                'description' => 'Information and Communications Technology',
                'cluster' => 'TechPro',
            ],
        ];

        foreach ($strands as $strand) {
            Strand::create($strand);
        }
    }
}
        