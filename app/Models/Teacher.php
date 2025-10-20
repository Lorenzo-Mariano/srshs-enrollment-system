<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'teachers';

    protected $primaryKey = 'TeacherID';

    protected $fillable = [
        'FirstName',
        'LastName',
        'Email',
        'Contact_Number',
        'Address',
        'DOB',
        'Gender',
        'Subject_Specialization',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'TeacherID', 'TeacherID');
    }

    public function subjects()
    {
        return $this->belongsToMany(Subject::class, 'schedules', 'TeacherID', 'SubjectID')
            ->withPivot(['Day', 'Start_Time', 'End_Time'])
            ->distinct();
    }

    public function strand()
    {
        return $this->belongsTo(Strand::class, 'Subject_Specialization', 'StrandID');
    }

    public function getSpecializationAttribute()
    {
        return $this->strand ? $this->strand->Strand_Name : 'N/A';
    }

    public function getDisplayNameAttribute()
    {
        $first = $this->FirstName ?? '';
        $last = $this->LastName ?? '';
        $name = trim($first.' '.$last);

        return $name;
    }
}
