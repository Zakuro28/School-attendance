<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;

class AttendanceController extends Controller
{
    // Full attendance history for the logged-in student, grouped by subject
    public function index()
    {
        $student = auth()->user();

        $records = AttendanceRecord::where('student_id', $student->id)
                                   ->with('classSubject.subject')
                                   ->orderBy('date', 'desc')
                                   ->get()
                                   ->groupBy(fn($r) => $r->classSubject->subject->name);

        return view('student.attendance.index', compact('records'));
    }
}
