<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ActiveQrcode;
use App\Models\Attendance;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;

class QRController extends Controller
{
    /**
     * Lecturer generates QR code for a course
     */
    public function generate($courseId)
    {
        $lecturer = Auth::guard('lecturer')->user();

        // Delete any old QR for this course (very important!)
        ActiveQrcode::where('course_id', $courseId)->delete();

        // Create brand new QR
        $token = \Str::random(60);

        ActiveQrcode::create([
            'course_id'   => $courseId,
            'lecturer_id' => $lecturer->id,
            'token'       => $token,
            'expires_at'  => Carbon::now()->addMinutes(30),
        ]);

        $url = url('/mark-attendance?token=' . $token);

        return view('lecturer.qr', compact('url'));
    }

    /**
     * Student scans QR or clicks link → attendance marked
     */
    public function markAttendance(Request $request)
    {
        $token = $request->query('token');

        $qr = ActiveQrcode::where('token', $token)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$qr) {
            return view('qr_expired');
        }

        $student = Auth::guard('student')->user();

        // Prevent duplicate attendance today
        $alreadyMarked = Attendance::where('student_id', $student->id)
            ->where('course_id', $qr->course_id)
            ->whereDate('date', today())
            ->exists();

        if (!$alreadyMarked) {
            Attendance::create([
                'student_id' => $student->id,
                'course_id'  => $qr->course_id,
                'date'       => today(),
                'time'       => now(),
            ]);
        }

        return view('qr_success', ['student' => $student]);
    }
}