<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActiveQrcode extends Model
{
    protected $fillable = ['course_id', 'lecturer_id', 'token', 'expires_at'];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lecturer()
    {
        return $this->belongsTo(Lecturer::class);
    }
}