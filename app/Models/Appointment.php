<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'appointments';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'speciality',
        'message',
        'doctor',   // نام داکتر
        'status'    // pending / accept
    ];
    public function doctor()
{
    return $this->belongsTo(Doctor::class);
}
public function user()
{
    return $this->belongsTo(User::class);
}

}
