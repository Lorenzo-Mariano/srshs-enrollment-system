<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $table = 'rooms';

    protected $primaryKey = 'RoomID';

    protected $fillable = [
        'Room_Number',
        'Building',
        'Floor',
        'Room_Type',
        'StrandID',
        'Grade_Level',
        'Capacity',
        'is_available',
    ];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'RoomID', 'RoomID');
    }

    public function strand()
    {
        return $this->belongsTo(Strand::class, 'StrandID', 'StrandID');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'RoomID', 'RoomID');
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }
}
