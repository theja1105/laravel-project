<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lecturer;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;

class AuthController extends Controller
{
    // Show Forms
    public function showLogin()
    {
        return View::make('auth.login');
    }

    public function showStudentRegister()
    {
        return View::make('auth.student_register');
    }

    public function showLecturerRegister()
    {
        return View::make('auth.lecturer_register');
    }

    // STUDENT PUBLIC REGISTRATION — WORKS 100%
    public function registerStudent(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:students,email',
            'student_id' => 'required|string|unique:students,student_id',
            'password'   => 'required|min:6|confirmed',
        ]);

        $exists = Student::where('email', $request->email)
                         ->where('status', '!=', 'rejected')
                         ->exists();

        if ($exists) {
            return back()->with('error', 'You have already submitted a registration request!');
        }

        Student::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'student_id' => $request->student_id,
            'password'   => Hash::make($request->password),
            'status'     => 'pending'   // ← THIS MAKES IT APPEAR IN ADMIN DASHBOARD
        ]);

        return back()->with('success', 'Registration submitted! Waiting for admin approval.');
    }

    // LECTURER PUBLIC REGISTRATION — WORKS 100%
    public function registerLecturer(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:lecturers,email',
            'department' => 'required|string',
            'password'   => 'required|min:6|confirmed',
        ]);

        $exists = Lecturer::where('email', $request->email)
                          ->where('status', '!=', 'rejected')
                          ->exists();

        if ($exists) {
            return back()->with('error', 'You have already submitted a registration request!');
        }

        Lecturer::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'department' => $request->department,
            'password'   => Hash::make($request->password),
            'status'     => 'pending'
        ]);

        return back()->with('success', 'Registration submitted! Waiting for admin approval.');
    }

    // LOGIN — ALL GUARDS
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            return redirect('/admin/dashboard');
        }

        if (Auth::guard('lecturer')->attempt($credentials)) {
            if (Auth::guard('lecturer')->user()->status !== 'approved') {
                Auth::guard('lecturer')->logout();
                return back()->with('error', 'Your account is not approved yet.');
            }
            return redirect('/lecturer/dashboard');
        }

        if (Auth::guard('student')->attempt($credentials)) {
            if (Auth::guard('student')->user()->status !== 'approved') {
                Auth::guard('student')->logout();
                return back()->with('error', 'Your account is not approved yet.');
            }
            return redirect('/student/dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // LOGOUT
    public function logout()
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }
        if (Auth::guard('lecturer')->check()) {
            Auth::guard('lecturer')->logout();
        }
        if (Auth::guard('student')->check()) {
            Auth::guard('student')->logout();
        }
        return redirect('/');
    }
}