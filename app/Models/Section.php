<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $table = 'sections';

    protected $primaryKey = 'SectionID';

    protected $fillable = [
        'school_year_id',
        'Section_Name',
        'description',
        'StrandID',
        'Grade_Level',
    ];

    public function schoolYear()
    {
        return $this->hasOne(SchoolYear::class, 'id', 'school_year_id');
    }

    public function strand()
    {
        return $this->belongsTo(Strand::class, 'StrandID', 'StrandID');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'SectionID', 'SectionID');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'SectionID', 'SectionID')->with('registration');
    }

    public function rooms()
    {
        return $this->belongsToMany(Room::class, 'schedules', 'SectionID', 'RoomID')
            ->withPivot(['Day', 'Start_Time', 'End_Time']);
    }
}
