<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Lecturer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'department', 'status'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Remove the booted() hashing — we do it manually in controller
    // (double hashing was breaking login)

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_lecturer');
    }
}