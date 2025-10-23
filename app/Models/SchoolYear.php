<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolYear extends Model
{
    protected $fillable = [
        'start',
        'end',
        'is_current',
    ];

    public function name()
    {
        return $this->start.'-'.$this->end;
    }
}
