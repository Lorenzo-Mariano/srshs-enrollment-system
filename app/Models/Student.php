<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    protected $table = 'students';

    protected $primaryKey = 'StudentID';

    public $timestamps = false;

    protected $fillable = [
        'RegistrationID',
        'DOB',
        'Gender',
        'Address',
        'ContactNo',
        'Email',
        'StrandID',
        'GradeLevel',
        'SectionID',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    public function registration()
    {
        return $this->belongsTo(StudentRegistration::class, 'RegistrationID', 'RegistrationID');
    }

    public function strand()
    {
        return $this->belongsTo(Strand::class, 'StrandID', 'StrandID');
    }

    public function section()
    {
        return $this->belongsTo(Section::class, 'SectionID', 'SectionID');
    }

    public function room()
    {
        return $this->belongsTo(Room::class, 'RoomID', 'RoomID');
    }
}
