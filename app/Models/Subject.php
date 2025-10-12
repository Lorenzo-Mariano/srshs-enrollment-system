<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $table = 'subjects';

    protected $primaryKey = 'SubjectID';

    protected $fillable = [
        'name',
        'StrandID',
        'subject_type', // Core or Elective
        'Semester', // 1st Semester or 2nd Semester or Both
        'Grade_Level', // Grade 11 or 12 or Both
        'description',
    ];

    public function strand()
    {
        return $this->belongsTo(Strand::class, 'StrandID', 'StrandID');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'SubjectID');
    }

    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'schedules', 'SubjectID', 'TeacherID')
            ->withPivot(['Day', 'Start_Time', 'End_Time'])
            ->distinct();
    }
}
