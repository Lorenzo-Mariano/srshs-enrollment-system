<?php

namespace Database\Factories;

use App\Models\Barangay;
use App\Models\City;
use App\Models\Province;
use App\Models\School;
use App\Models\Strand;
use App\Models\StudentRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentRegistrationFactory extends Factory
{
    protected $model = StudentRegistration::class;

    public function definition(): array
    {
        $gender = $this->faker->randomElement(['Male', 'Female', 'Other']);
        $firstName = $gender === 'Male' ? $this->faker->firstNameMale() : $this->faker->firstNameFemale();

        $status = $this->faker->randomElement(['Pending', 'Approved', 'Rejected']);
        $applicationDate = $this->faker->dateTimeBetween('-6 months', 'now');
        $approvedDate = null;
        $rejectedDate = null;

        if ($status === 'Approved') {
            $approvedDate = $this->faker->dateTimeBetween($applicationDate, 'now');
        } elseif ($status === 'Rejected') {
            $rejectedDate = $this->faker->dateTimeBetween($applicationDate, 'now');
        }

        $strandId = Strand::inRandomOrder()->first()->StrandID ?? 1;
        $province = Province::inRandomOrder()->first();
        $city = $province ? City::where('province_code', $province->province_code)->inRandomOrder()->first() : null;
        $barangay = $city ? Barangay::where('city_code', $city->city_code)->inRandomOrder()->first() : null;

        // Determine if this is a returning learner (30% chance)
        $isReturningLearner = $this->faker->boolean(30);

        // Generate DOB between 15-19 years ago for reasonable high school age
        $dob = $this->faker->dateTimeBetween('-19 years', '-15 years');

        // Initialize returning learner fields
        $lastGradeLevel = null;
        $lastSyStart = null;
        $lastSyEnd = null;
        $lastSchool = null;

        // If returning learner, populate all related fields
        if ($isReturningLearner) {
            $lastSchool = School::inRandomOrder()->first();
            $lastGradeLevel = $this->faker->randomElement(['Grade 10', 'Grade 11']);

            // Calculate a reasonable last school year based on DOB and current date
            // For example, if they're 17 now, their last school year might have been 1-2 years ago
            $currentYear = (int) date('Y');
            $lastSyStart = $currentYear - $this->faker->numberBetween(1, 3);
            $lastSyEnd = $lastSyStart + 1;
        }

        return [
            'LRN' => $this->faker->unique()->numerify('1###########'),
            'FirstName' => $firstName,
            'MiddleName' => $this->faker->optional(0.7)->firstName(),
            'LastName' => $this->faker->lastName(),
            'DOB' => $dob,
            'Gender' => $gender,
            'ContactNo' => $this->faker->numerify('09#########'),
            'Email' => $this->faker->unique()->safeEmail(),
            'Strand' => $strandId,
            'GradeLevel' => $this->faker->randomElement(['Grade 11', 'Grade 12']),
            'semester' => $this->faker->randomElement(['1st Semester', '2nd Semester']),
            'Form138' => $this->faker->optional(0.9)->word().'.pdf',
            'PSA' => $this->faker->optional(0.9)->word().'.pdf',

            'father_first_name' => $this->faker->firstNameMale(),
            'father_middle_name' => $this->faker->optional()->firstNameMale(),
            'father_last_name' => $this->faker->lastName(),
            'mother_first_name' => $this->faker->firstNameFemale(),
            'mother_middle_name' => $this->faker->optional()->firstNameFemale(),
            'mother_last_name' => $this->faker->lastName(),
            'guardian_first_name' => $this->faker->optional()->firstName(),
            'guardian_middle_name' => $this->faker->optional()->firstName(),
            'guardian_last_name' => $this->faker->optional()->lastName(),

            'FatherContactNo' => $this->faker->numerify('09#########'),
            'MotherContactNo' => $this->faker->numerify('09#########'),
            'GuardianContactNo' => $this->faker->optional()->numerify('09#########'),

            'province_code' => $province->province_code ?? '0000',
            'city_code' => $city->city_code ?? '000000',
            'brgy_code' => $barangay->brgy_code ?? '000000000',
            'house_num' => $this->faker->buildingNumber(),
            'street' => $this->faker->streetName(),

            // returning learner fields - either all filled or all null
            'LastGradeLevel' => $lastGradeLevel,
            'last_sy_attended_start' => $lastSyStart,
            'last_sy_attended_end' => $lastSyEnd,
            'last_school_attended' => $isReturningLearner ? ($lastSchool->beis_id ?? null) : null,

            'application_date' => $applicationDate,
            'approved_date' => $approvedDate,
            'rejected_date' => $rejectedDate,
            'current_status' => $status,
            'is_4ps' => $this->faker->boolean(10),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_status' => 'Approved',
            'approved_date' => $this->faker->dateTimeBetween($attributes['application_date'] ?? '-6 months', 'now'),
            'rejected_date' => null,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_status' => 'Rejected',
            'rejected_date' => $this->faker->dateTimeBetween($attributes['application_date'] ?? '-6 months', 'now'),
            'approved_date' => null,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_status' => 'Pending',
            'approved_date' => null,
            'rejected_date' => null,
        ]);
    }
}
