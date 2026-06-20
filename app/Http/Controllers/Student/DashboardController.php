<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;

class DashboardController extends Controller
{
    public function index()
    {
        $student    = auth()->user();
        $enrollment = $student->enrollment?->load('schoolClass');

        // Group attendance records by subject, compute totals and percentage
        $summary = AttendanceRecord::where('student_id', $student->id)
            ->with('classSubject.subject')
            ->get()
            ->groupBy('class_subject_id')
            ->map(function ($group) {
                $total   = $group->count();
                $present = $group->where('status', 'present')->count();
                return [
                    'subject'    => $group->first()->classSubject->subject->name,
                    'present'    => $present,
                    'absent'     => $group->where('status', 'absent')->count(),
                    'late'       => $group->where('status', 'late')->count(),
                    'total'      => $total,
                    'percentage' => $total > 0 ? round(($present / $total) * 100) : 0,
                ];
            })
            ->sortByDesc('percentage')
            ->values();

        // Last 5 records for the "recent activity" list
        $recent = AttendanceRecord::where('student_id', $student->id)
                                  ->with('classSubject.subject')
                                  ->orderBy('date', 'desc')
                                  ->limit(5)
                                  ->get();

        return view('student.dashboard', compact('enrollment', 'summary', 'recent'));
    }
}
