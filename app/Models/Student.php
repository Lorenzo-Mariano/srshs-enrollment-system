<?php

namespace App\Models;

use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable implements CanResetPassword
{
    use CanResetPasswordTrait, HasFactory, Notifiable;

    protected $table = 'students';

    protected $primaryKey = 'StudentID';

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
        'last_active_at',
    ];

    protected $hidden = [
        'password',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class, 'RegistrationID', 'RegistrationID');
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

    public function getEmailForPasswordReset()
    {
        return $this->Email;
    }

    public function routeNotificationForMail()
    {
        return $this->Email;
    }
}
