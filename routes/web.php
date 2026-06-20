<?php

// ═══════════════════════════════════════════════════════════════════════════════
// routes/web.php — All application routes
//
// Routes are split into three role groups:
//   • /admin/*   → only users with role = 'admin'
//   • /teacher/* → only users with role = 'teacher'
//   • /student/* → only users with role = 'student'
//
// The 'auth' middleware checks the user is logged in.
// The 'role:xxx' middleware checks they have the right role (see CheckRole.php).
// ═══════════════════════════════════════════════════════════════════════════════

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Teacher;
use App\Http\Controllers\Student;

// ─── Root redirect ────────────────────────────────────────────────────────────
// When someone visits "/", send them to their role dashboard.
// If not logged in, Breeze's auth middleware will redirect them to /login.
Route::get('/', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    return match (auth()->user()->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'teacher' => redirect()->route('teacher.dashboard'),
        'student' => redirect()->route('student.dashboard'),
        default   => redirect()->route('login'),
    };
})->name('home');

// ─── Admin routes ─────────────────────────────────────────────────────────────
// All routes here require: logged in + role = 'admin'
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

    // Dashboard — overview stats
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // User management — create/edit/delete Admin, Teacher, Student accounts
    Route::resource('users', Admin\UserController::class);

    // Class management — homeroom classes like "Grade 7-A"
    // We use ->parameters() because 'class' is a reserved word in PHP
    Route::resource('classes', Admin\ClassController::class)
         ->parameters(['classes' => 'schoolClass']);

    // Subject management — subjects like "Mathematics", "Science"
    Route::resource('subjects', Admin\SubjectController::class);

    // Assignments — which teacher teaches which subject to which class
    Route::resource('assignments', Admin\AssignmentController::class);

    // Enrollments — which student belongs to which homeroom class
    Route::resource('enrollments', Admin\EnrollmentController::class);

    // Reports — view and export attendance data
    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');
});

// ─── Teacher routes ───────────────────────────────────────────────────────────
// All routes here require: logged in + role = 'teacher'
Route::prefix('teacher')
    ->name('teacher.')
    ->middleware(['auth', 'role:teacher'])
    ->group(function () {

    // Dashboard — shows the teacher's assigned classes for today
    Route::get('/dashboard', [Teacher\DashboardController::class, 'index'])->name('dashboard');

    // Mark attendance — select class + subject + date, then tick off each student
    Route::get('/attendance/mark', [Teacher\AttendanceController::class, 'mark'])->name('attendance.mark');
    Route::post('/attendance/mark', [Teacher\AttendanceController::class, 'store'])->name('attendance.store');

    // History — view all attendance records this teacher has submitted
    Route::get('/attendance/history', [Teacher\AttendanceController::class, 'history'])->name('attendance.history');
});

// ─── Student routes ───────────────────────────────────────────────────────────
// All routes here require: logged in + role = 'student'
Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'role:student'])
    ->group(function () {

    // Dashboard — attendance summary (percentage per subject)
    Route::get('/dashboard', [Student\DashboardController::class, 'index'])->name('dashboard');

    // Full attendance history — all records for this student
    Route::get('/attendance', [Student\AttendanceController::class, 'index'])->name('attendance.index');
});

// ─── Auth routes (provided by Laravel Breeze) ────────────────────────────────
// This file adds: /login, /logout, /forgot-password, /reset-password
// Registration routes are removed from routes/auth.php (admin creates accounts)
require __DIR__.'/auth.php';
