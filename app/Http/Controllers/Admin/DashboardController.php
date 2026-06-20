<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;

class DashboardController extends Controller
{
    // Shows the admin overview page with summary statistics
    public function index()
    {
        return view('admin.dashboard', [
            'totalStudents'    => User::where('role', 'student')->count(),
            'totalTeachers'    => User::where('role', 'teacher')->count(),
            'totalClasses'     => SchoolClass::count(),
            'totalSubjects'    => Subject::count(),
            // Last 10 attendance records for the "recent activity" table
            'recentAttendance' => AttendanceRecord::with([
                                    'student',
                                    'classSubject.subject',
                                    'classSubject.schoolClass',
                                  ])
                                  ->latest()
                                  ->limit(10)
                                  ->get(),
        ]);
    }
}
