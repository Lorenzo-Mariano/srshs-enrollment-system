<?php

namespace Database\Factories;

use App\Models\Section;
use App\Models\Student;
use App\Models\StudentRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static $hashedPassword = null;
        if ($hashedPassword === null) {
            $hashedPassword = Hash::make('password');
        }

        return [
            'RegistrationID' => null,
            'DOB' => $this->faker->date('Y-m-d', '-15 years'),
            'Gender' => $this->faker->randomElement(['Male', 'Female', 'Other']),
            'ContactNo' => $this->faker->numerify('09#########'),
            'Email' => $this->faker->unique()->safeEmail(),
            'StrandID' => 1,
            'GradeLevel' => $this->faker->randomElement(['Grade 11', 'Grade 12']),
            'SectionID' => null,
            'password' => $hashedPassword,
            'remember_token' => Str::random(10),
            'last_active_at' => $this->faker->optional(0.7)->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Configure the student to use data from an approved registration.
     */
    public function fromRegistration(StudentRegistration $registration): static
    {
        static $sectionsByStrand = null;

        if ($sectionsByStrand === null) {
            $sectionsByStrand = Section::all()->groupBy('StrandID');
        }

        return $this->state(function (array $attributes) use ($registration, $sectionsByStrand) {
            $strandSections = $sectionsByStrand[$registration->Strand] ?? collect();
            $section = $strandSections->random() ?? null;

            return [
                'RegistrationID' => $registration->RegistrationID,
                'DOB' => $registration->DOB,
                'Gender' => $registration->Gender,
                'ContactNo' => $registration->ContactNo,
                'Email' => $registration->Email,
                'StrandID' => $registration->Strand,
                'GradeLevel' => $registration->GradeLevel,
                'SectionID' => $section?->SectionID,
            ];
        });
    }

    /**
     * Indicate that the student has been active recently.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'last_active_at' => $this->faker->dateTimeBetween('-7 days', 'now'),
        ]);
    }

    /**
     * Indicate that the student has been inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'last_active_at' => $this->faker->optional(0.5)->dateTimeBetween('-3 months', '-1 month'),
        ]);
    }
}
