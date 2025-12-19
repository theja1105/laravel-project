<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\QRController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/* ==================== AUTH ==================== */

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register/student', [AuthController::class, 'showStudentRegister']);
Route::post('/register/student', [AuthController::class, 'registerStudent']);

Route::get('/register/lecturer', [AuthController::class, 'showLecturerRegister']);
Route::post('/register/lecturer', [AuthController::class, 'registerLecturer']);

/* ==================== ADMIN ROUTES ==================== */

Route::middleware('auth:admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    /* ---------- ADD USER PAGES (GET) ---------- */
    Route::get('/add-student', [AdminController::class, 'showAddStudent'])
        ->name('add-student-page');

    Route::get('/add-lecturer', [AdminController::class, 'showAddLecturer'])
        ->name('add-lecturer-page');

    /* ---------- ADD USER ACTIONS (POST) ---------- */
    Route::post('/add-student', [AdminController::class, 'addStudent'])
        ->name('add-student');

    Route::post('/add-lecturer', [AdminController::class, 'addLecturer'])
        ->name('add-lecturer');

    /* ---------- APPROVAL ACTIONS ---------- */
    Route::post('/approve-student/{id}', [AdminController::class, 'approveStudent'])
        ->name('approve-student');

    Route::post('/reject-student/{id}', [AdminController::class, 'rejectStudent'])
        ->name('reject-student');

    Route::post('/approve-lecturer/{id}', [AdminController::class, 'approveLecturer'])
        ->name('approve-lecturer');

    Route::post('/reject-lecturer/{id}', [AdminController::class, 'rejectLecturer'])
        ->name('reject-lecturer');
});

/* ==================== LECTURER ROUTES ==================== */

Route::middleware('auth:lecturer')
    ->prefix('lecturer')
    ->name('lecturer.')
    ->group(function () {

    Route::get('/dashboard', [LecturerController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/generate-qr/{course}', [QRController::class, 'generate'])
        ->name('generate-qr');

    Route::get('/attendance/{course}', [LecturerController::class, 'attendance'])
        ->name('attendance');
});

/* ==================== STUDENT ROUTES ==================== */

Route::middleware('auth:student')
    ->prefix('student')
    ->name('student.')
    ->group(function () {

    Route::get('/dashboard', [StudentController::class, 'dashboard'])
        ->name('dashboard');

    Route::get('/scan', [StudentController::class, 'scan'])
        ->name('scan');

    Route::get('/subject/{course}', [StudentController::class, 'subject'])
        ->name('subject');
});

/* ==================== PUBLIC QR SCAN ==================== */

Route::get('/mark-attendance', [QRController::class, 'markAttendance'])
    ->name('mark-attendance');
