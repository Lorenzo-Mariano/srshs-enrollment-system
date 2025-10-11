<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barangay extends Model
{
    protected $primaryKey = 'brgy_code';

    protected $casts = [
        'brgy_code' => 'string',
        'city_code' => 'string',
    ];
}
