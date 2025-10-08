<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\StudentRegistration;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $approvedRegistrations = StudentRegistration::where('current_status', 'Approved')->get();

        foreach ($approvedRegistrations as $registration) {
            $existingStudent = Student::where('RegistrationID', $registration->RegistrationID)->first();

            if (! $existingStudent) {
                $student = Student::factory()->fromRegistration($registration)->create();

                if (rand(0, 1)) {
                    $student->update(['last_active_at' => now()->subDays(rand(0, 14))]);
                }
            }
        }
    }
}
