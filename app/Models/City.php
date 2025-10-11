<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $primaryKey = 'city_code';

    protected $casts = [
        'city_code' => 'string',
        'province_code' => 'string',
    ];
}
