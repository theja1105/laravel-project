<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use App\Models\Attendance;

class LecturerController extends Controller
{
    public function dashboard()
    {
        $lecturer = Auth::guard('lecturer')->user();
        $courses = $lecturer->courses;
        return View::make('lecturer.dashboard', compact('courses'));
    }

    public function attendance($courseId)
    {
        $attendances = Attendance::where('course_id', $courseId)
            ->with('student')  // Now works because of relationship in Attendance model
            ->orderByDesc('date')
            ->get();
        return View::make('lecturer.attendance', compact('attendances'));
    }
}