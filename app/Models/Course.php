<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['code', 'name'];

    public function lecturers()
    {
        return $this->belongsToMany(Lecturer::class, 'course_lecturer');
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'course_student');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}