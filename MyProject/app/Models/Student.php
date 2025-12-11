<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name','age'];

    public function courses()
    {
    return $this->belongsToMany(Course::class, 'course_student', 'student_id', 'course_id');
    }
}
