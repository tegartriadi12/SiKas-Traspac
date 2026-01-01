<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'app_name',
        'tagline',
        'village_name',
        'logo',
        'district',
        'address',
        'phone',
    ];
}
