<?php

namespace Database\Factories;

use App\Models\Strand;
use App\Models\StudentRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentRegistrationFactory extends Factory
{
    protected $model = StudentRegistration::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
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

        try {
            $strandId = Strand::inRandomOrder()->first()->StrandID ?? 1;
        } catch (\Exception $e) {
            $strandId = 1;
        }

        return [
            'FirstName' => $firstName,
            'MiddleName' => $this->faker->optional(0.7)->firstName(),
            'LastName' => $this->faker->lastName(),
            'DOB' => $this->faker->dateTimeBetween('-18 years', '-16 years'),
            'Gender' => $gender,
            'Address' => $this->faker->address(),
            'ContactNo' => $this->faker->numerify('09#########'),
            'Email' => $this->faker->unique()->safeEmail(),
            'GradeLevel' => $this->faker->randomElement(['Grade 11', 'Grade 12']),
            'Form138' => $this->faker->optional(0.9)->word().'.pdf',
            'PSA' => $this->faker->optional(0.9)->word().'.pdf',
            'Strand' => $strandId,
            'FatherFullName' => $this->faker->name('male'),
            'MotherFullName' => $this->faker->name('female'),
            'FatherContactNo' => $this->faker->numerify('09#########'),
            'MotherContactNo' => $this->faker->numerify('09#########'),
            'application_date' => $applicationDate,
            'approved_date' => $approvedDate,
            'rejected_date' => $rejectedDate,
            'current_status' => $status,
        ];
    }

    /**
     * Indicate that the registration is approved.
     */
    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_status' => 'Approved',
            'approved_date' => $this->faker->dateTimeBetween($attributes['application_date'] ?? '-6 months', 'now'),
            'rejected_date' => null,
        ]);
    }

    /**
     * Indicate that the registration is rejected.
     */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_status' => 'Rejected',
            'rejected_date' => $this->faker->dateTimeBetween($attributes['application_date'] ?? '-6 months', 'now'),
            'approved_date' => null,
        ]);
    }

    /**
     * Indicate that the registration is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_status' => 'Pending',
            'approved_date' => null,
            'rejected_date' => null,
        ]);
    }
}
