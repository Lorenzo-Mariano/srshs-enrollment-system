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
        // Get only approved registrations that don't already have a student record
        $approvedRegistrations = StudentRegistration::where('current_status', 'Approved')
            ->whereNotIn('RegistrationID', function ($query) {
                $query->select('RegistrationID')->from('students')->whereNotNull('RegistrationID');
            })
            ->get();

        $this->command->info("  Creating {$approvedRegistrations->count()} students from approved registrations");

        foreach ($approvedRegistrations as $registration) {
            $student = Student::factory()->fromRegistration($registration)->create();

            if (rand(0, 1)) {
                $student->update(['last_active_at' => now()->subDays(rand(0, 14))]);
            }
        }
    }
}
