<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'course',
        'year_level',
    ];
    protected $casts = [
        'phone_number' => 'encrypted'

    ];
}
