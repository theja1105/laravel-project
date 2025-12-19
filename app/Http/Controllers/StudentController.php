<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\ActiveQrcode;
use App\Models\Attendance;
use Carbon\Carbon;

class StudentController extends Controller
{
    // STUDENT DASHBOARD — SHOWS ALL ENROLLED SUBJECTS
    public function dashboard()
    {
        $student = Auth::guard('student')->user();
        $courses = $student->courses;

        // Get active QR codes for student's enrolled courses
        $activeQrs = ActiveQrcode::with('course')
            ->whereIn('course_id', $courses->pluck('id'))
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->get();

        return view('student.dashboard', compact('courses', 'activeQrs'));
    }

    // DEDICATED SUBJECT PAGE — WHEN STUDENT CLICKS A SUBJECT
    public function subject($courseId)
    {
        $student = Auth::guard('student')->user();

        // Make sure student is enrolled in this course
        $course = $student->courses()->findOrFail($courseId);

        // Check for active QR code
        $activeQr = ActiveQrcode::where('course_id', $course->id)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        // Calculate attendance percentage
        $totalClasses = Attendance::where('course_id', $course->id)
            ->distinct('date')
            ->count('date');

        $attended = Attendance::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->distinct('date')
            ->count('date');

        $attendancePercentage = $totalClasses > 0 ? round(($attended / $totalClasses) * 100) : 0;

        return view('student.subject', compact('course', 'activeQr', 'attendancePercentage'));
    }

    // Optional: Keep old scan page if you want
    public function scan()
    {
        return view('student.scan');
    }
}