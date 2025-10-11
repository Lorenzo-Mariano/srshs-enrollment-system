<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentRegistration extends Model
{
    use HasFactory;

    protected $table = 'student_registration';

    protected $primaryKey = 'RegistrationID';

    protected $fillable = [
        'FirstName',
        'MiddleName',
        'LastName',
        'DOB',
        'Gender',
        'Address',
        'ContactNo',
        'Email',
        'GradeLevel',
        'Form138',
        'Strand',
        'FatherFullName',
        'MotherFullName',
        'FatherContactNo',
        'MotherContactNo',
        'application_date',
        'approved_date',
        'rejected_date',
        'current_status',

        // Newly added fields
        'LRN',
        'is_4ps',
        'semester',
        'father_first_name',
        'father_last_name',
        'father_middle_name',
        'mother_first_name',
        'mother_last_name',
        'mother_middle_name',
        'guardian_first_name',
        'guardian_last_name',
        'guardian_middle_name',
        'province_code',
        'city_code',
        'brgy_code',
        'house_num',
        'street',
        'is_returning_learner',
        'LastGradeLevel',
        'school_year_start',
        'school_year_end',
        'last_school_attended',
    ];

    protected $dates = [
        'application_date',
        'approved_date',
        'rejected_date',
    ];

    /**
     * Relations
     */
    public function student()
    {
        return $this->hasOne(Student::class, 'RegistrationID', 'RegistrationID');
    }

    public function chosen_strand()
    {
        return $this->belongsTo(Strand::class, 'Strand', 'StrandID');
    }

    public function last_school()
    {
        return $this->belongsTo(School::class, 'last_school_attended', 'beis_id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_code', 'province_code');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_code', 'city_code');
    }

    public function barangay()
    {
        return $this->belongsTo(Barangay::class, 'brgy_code', 'brgy_code');
    }

    /**
     * Simple validation helper
     */
    public static function validateFields($data)
    {
        foreach (self::$fillable as $field) {
            if (! array_key_exists($field, $data) || $data[$field] === null) {
                return 'Please fill up all fields';
            }
        }

        return null;
    }

    /**
     * Helper methods
     */
    public function fatherFullName()
    {
        return trim("{$this->father_first_name} {$this->father_middle_name} {$this->father_last_name}");
    }

    public function motherFullName()
    {
        return trim("{$this->mother_first_name} {$this->mother_middle_name} {$this->mother_last_name}");
    }

    public function guardianFullName()
    {
        return trim("{$this->guardian_first_name} {$this->guardian_middle_name} {$this->guardian_last_name}");
    }

    public function fullAddress()
    {
        $parts = array_filter([
            $this->house_num,
            $this->street,
            optional($this->barangay)->name ?? $this->brgy_code,
            optional($this->city)->name ?? $this->city_code,
            optional($this->province)->name ?? $this->province_code,
        ]);

        return implode(', ', $parts);
    }
}
