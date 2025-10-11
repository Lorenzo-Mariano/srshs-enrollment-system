<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $primaryKey = 'province_code';

    protected $casts = [
        'province_code' => 'string',
    ];
}
