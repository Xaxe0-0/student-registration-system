<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'course',
        'year_level',
        'department_id',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}