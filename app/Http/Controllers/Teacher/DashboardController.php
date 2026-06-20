<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth()->user();

        // Get all class-subjects this teacher is assigned to
        $assignments = $teacher->classSubjects()
                               ->with(['schoolClass', 'subject'])
                               ->get();

        // Show how many sessions have been marked today vs. total assignments
        $today       = now()->toDateString();
        $markedToday = AttendanceRecord::where('marked_by', $teacher->id)
                                       ->whereDate('date', $today)
                                       ->distinct('class_subject_id')
                                       ->count('class_subject_id');

        return view('teacher.dashboard', compact('assignments', 'markedToday', 'today'));
    }
}
