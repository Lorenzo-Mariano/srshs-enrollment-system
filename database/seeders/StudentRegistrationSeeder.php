<?php

namespace Database\Seeders;

use App\Models\StudentRegistration;
use Illuminate\Database\Seeder;

class StudentRegistrationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StudentRegistration::factory(81)->approved()->create();
        StudentRegistration::factory(5)->rejected()->create();
        StudentRegistration::factory(5)->pending()->create();
    }
}
