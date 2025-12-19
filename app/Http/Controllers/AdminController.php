<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lecturer;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ---------------- Dashboard ----------------
    public function dashboard()
    {
        $pendingStudents  = Student::where('status', 'pending')->get();
        $pendingLecturers = Lecturer::where('status', 'pending')->get();

        return view('admin.dashboard', compact('pendingStudents', 'pendingLecturers'));
    }

    // ---------------- Show Add Forms ----------------
    public function showAddStudent()
    {
        return view('admin.add-student');
    }

    public function showAddLecturer()
    {
        return view('admin.add-lecturer');
    }

    // ---------------- Store New Student ----------------
    public function addStudent(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:students,email',
            'student_id' => 'required|string|unique:students,student_id',
            'password'   => 'required|string|min:6|confirmed',
            'courses.*'  => 'exists:courses,id',
        ]);

        $student = Student::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'student_id' => $request->student_id,
            'password'   => Hash::make($request->password),
            'status'     => 'approved', // or 'pending' if you want manual approval
        ]);

        if ($request->filled('courses')) {
            $student->courses()->attach($request->courses);
        }

        return back()->with('success', "Student '{$request->name}' added successfully!");
    }

    // ---------------- Store New Lecturer ----------------
    public function addLecturer(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:lecturers,email',
            'department' => 'required|string',
            'password'   => 'required|string|min:6|confirmed',
            'courses.*'  => 'exists:courses,id',
        ]);

        $lecturer = Lecturer::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'department' => $request->department,
            'password'   => Hash::make($request->password),
            'status'     => 'approved', // or 'pending'
        ]);

        if ($request->filled('courses')) {
            $lecturer->courses()->attach($request->courses);
        }

        return back()->with('success', "Lecturer '{$request->name}' added successfully!");
    }

    // ---------------- Approvals ----------------
    public function approveStudent($id)
    {
        Student::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Student approved successfully!');
    }

    public function rejectStudent($id)
    {
        Student::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Student rejected.');
    }

    public function approveLecturer($id)
    {
        Lecturer::findOrFail($id)->update(['status' => 'approved']);
        return back()->with('success', 'Lecturer approved successfully!');
    }

    public function rejectLecturer($id)
    {
        Lecturer::findOrFail($id)->update(['status' => 'rejected']);
        return back()->with('success', 'Lecturer rejected.');
    }
}
