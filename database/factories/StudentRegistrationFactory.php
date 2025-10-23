<?php

namespace Database\Factories;

use App\Models\Barangay;
use App\Models\City;
use App\Models\Province;
use App\Models\School;
use App\Models\SchoolYear;
use App\Models\Strand;
use App\Models\StudentRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentRegistrationFactory extends Factory
{
    protected $model = StudentRegistration::class;

    public function definition(): array
    {
        $currentSy = SchoolYear::where('is_current', true)->first();

        static $strands = null;
        static $schools = null;
        static $provinces = null;
        static $citiesByProvince = null;
        static $barangaysByCity = null;

        if ($strands === null) {
            $strands = Strand::query()->select('StrandID')->pluck('StrandID')->all();
            $schools = School::query()->select('beis_id')->pluck('beis_id')->all();
            $provinces = Province::query()->select('province_code')->pluck('province_code')->all();

            $citiesByProvince = City::query()
                ->select(['city_code', 'province_code'])
                ->get()
                ->groupBy('province_code')
                ->map(fn ($items) => $items->pluck('city_code')->all())
                ->toArray();

            $barangaysByCity = Barangay::query()
                ->select(['brgy_code', 'city_code'])
                ->get()
                ->groupBy('city_code')
                ->map(fn ($items) => $items->pluck('brgy_code')->all())
                ->toArray();
        }

        $gender = $this->faker->randomElement(['Male', 'Female']);
        $firstName = $gender === 'Male'
            ? $this->faker->firstNameMale()
            : $this->faker->firstNameFemale();

        $status = $this->faker->randomElement(['Pending', 'Approved', 'Rejected']);
        $applicationDate = $this->faker->dateTimeBetween('-6 months', 'now');
        $approvedDate = $status === 'Approved' ? $this->faker->dateTimeBetween($applicationDate, 'now') : null;
        $rejectedDate = $status === 'Rejected' ? $this->faker->dateTimeBetween($applicationDate, 'now') : null;

        $strandId = ! empty($strands) ? $this->faker->randomElement($strands) : 1;
        $provinceCode = ! empty($provinces) ? $this->faker->randomElement($provinces) : null;
        $cityCode = $provinceCode && isset($citiesByProvince[$provinceCode])
            ? $this->faker->randomElement($citiesByProvince[$provinceCode])
            : null;
        $brgyCode = $cityCode && isset($barangaysByCity[$cityCode])
            ? $this->faker->randomElement($barangaysByCity[$cityCode])
            : null;

        $isReturningLearner = $this->faker->boolean(30);
        $dob = $this->faker->dateTimeBetween('-19 years', '-15 years');

        $lastGradeLevel = null;
        $lastSyStart = null;
        $lastSyEnd = null;
        $lastSchool = null;

        if ($isReturningLearner && ! empty($schools)) {
            $lastSchool = $this->faker->randomElement($schools);
            $lastGradeLevel = $this->faker->randomElement(['Grade 10', 'Grade 11']);
            $currentYear = (int) date('Y');
            $lastSyStart = $currentYear - $this->faker->numberBetween(1, 3);
            $lastSyEnd = $lastSyStart + 1;
        }

        $hasFather = $this->faker->boolean(70);
        $hasMother = $this->faker->boolean(70);
        $hasGuardian = (! $hasFather && ! $hasMother) || $this->faker->boolean(30);
        $guardianRelations = ['Grandparent', 'Aunt', 'Uncle', 'Sibling', 'Relative', 'Other'];

        $father = $hasFather
            ? [
                'father_first_name' => $this->faker->firstNameMale(),
                'father_middle_name' => $this->faker->optional()->firstNameMale(),
                'father_last_name' => $this->faker->lastName(),
                'FatherContactNo' => $this->faker->numerify('09#########'),
            ]
            : [
                'father_first_name' => null,
                'father_middle_name' => null,
                'father_last_name' => null,
                'FatherContactNo' => null,
            ];

        $mother = $hasMother
            ? [
                'mother_first_name' => $this->faker->firstNameFemale(),
                'mother_middle_name' => $this->faker->optional()->firstNameFemale(),
                'mother_last_name' => $this->faker->lastName(),
                'MotherContactNo' => $this->faker->numerify('09#########'),
            ]
            : [
                'mother_first_name' => null,
                'mother_middle_name' => null,
                'mother_last_name' => null,
                'MotherContactNo' => null,
            ];

        $guardian = $hasGuardian
            ? [
                'guardian_first_name' => $this->faker->firstName(),
                'guardian_middle_name' => $this->faker->optional()->firstName(),
                'guardian_last_name' => $this->faker->lastName(),
                'GuardianContactNo' => $this->faker->numerify('09#########'),
                'guardian_relation' => $this->faker->randomElement($guardianRelations),
            ]
            : [
                'guardian_first_name' => null,
                'guardian_middle_name' => null,
                'guardian_last_name' => null,
                'GuardianContactNo' => null,
                'guardian_relation' => null,
            ];

        return array_merge([
            'school_year_id' => $currentSy->id,
            'LRN' => $this->faker->regexify('[1-6][0-9]{5}(1[2-9]|[2-9][0-9])[0-9]{4}'),

            'FirstName' => $firstName,
            'MiddleName' => $this->faker->optional(0.7)->firstName(),
            'LastName' => $this->faker->lastName(),
            'DOB' => $dob,
            'Gender' => $gender,
            'ContactNo' => $this->faker->numerify('09#########'),

            'Email' => strtolower($firstName).'.'.
                strtolower($this->faker->lastName()).
                $this->faker->randomNumber(4, true).'@example.com',

            'Strand' => $strandId,
            'GradeLevel' => $this->faker->randomElement(['Grade 11', 'Grade 12']),
            'semester' => $this->faker->randomElement(['1st Semester', '2nd Semester']),
            'Form138' => null,
            'PSA' => null,

            'province_code' => $provinceCode,
            'city_code' => $cityCode,
            'brgy_code' => $brgyCode,
            'house_num' => $this->faker->buildingNumber(),
            'street' => $this->faker->streetName(),

            'LastGradeLevel' => $lastGradeLevel,
            'last_sy_attended_start' => $lastSyStart,
            'last_sy_attended_end' => $lastSyEnd,
            'last_school_attended' => $isReturningLearner ? $lastSchool : null,

            'application_date' => $applicationDate,
            'approved_date' => $approvedDate,
            'rejected_date' => $rejectedDate,
            'current_status' => $status,
            'is_4ps' => $this->faker->boolean(10),
        ], $father, $mother, $guardian);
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
