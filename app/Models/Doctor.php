<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $table = 'doctors';

    protected $fillable = [
        'doctor_name',
        'doctor_phone',
        'specialty',
        'room_number',
        'doctor_image'
    ];
}
