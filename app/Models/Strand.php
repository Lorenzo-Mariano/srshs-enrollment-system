<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Strand extends Model
{
    protected $table = 'strands';

    protected $primaryKey = 'StrandID';

    protected $fillable = [
        'Strand_Name',
        'description',
        'cluster',
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'Strand', 'Strand_Name');
    }
}
