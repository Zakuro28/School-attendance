<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\SchoolClass;
use App\Models\Subject;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Show the attendance report page with optional filters
    public function index(Request $request)
    {
        $classes  = SchoolClass::orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        // Start with all records, eager-load related data
        $query = AttendanceRecord::with([
            'student',
            'classSubject.subject',
            'classSubject.schoolClass',
        ]);

        // Apply filters from the URL query string
        if ($request->filled('class_id')) {
            $query->whereHas('classSubject', fn($q) =>
                $q->where('school_class_id', $request->class_id)
            );
        }

        if ($request->filled('subject_id')) {
            $query->whereHas('classSubject', fn($q) =>
                $q->where('subject_id', $request->subject_id)
            );
        }

        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $records = $query->orderBy('date', 'desc')->get();

        // Build a summary grouped by student + subject
        // Each entry shows: student name, subject, present/absent/late counts, percentage
        $summary = $records
            ->groupBy(fn($r) => $r->student_id . '-' . $r->class_subject_id)
            ->map(function ($group) {
                $first   = $group->first();
                $total   = $group->count();
                $present = $group->where('status', 'present')->count();

                return [
                    'student_name' => $first->student->name,
                    'subject_name' => $first->classSubject->subject->name,
                    'class_name'   => $first->classSubject->schoolClass->name,
                    'present'      => $present,
                    'absent'       => $group->where('status', 'absent')->count(),
                    'late'         => $group->where('status', 'late')->count(),
                    'total'        => $total,
                    'percentage'   => $total > 0 ? round(($present / $total) * 100) : 0,
                ];
            })
            ->sortBy('student_name')
            ->values();

        return view('admin.reports.index', compact('classes', 'subjects', 'summary', 'records'));
    }

    // Stream a CSV file download with the filtered data
    public function export(Request $request)
    {
        $query = AttendanceRecord::with([
            'student',
            'classSubject.subject',
            'classSubject.schoolClass',
            'markedByTeacher',
        ]);

        // Same filters as the index action
        if ($request->filled('class_id')) {
            $query->whereHas('classSubject', fn($q) =>
                $q->where('school_class_id', $request->class_id)
            );
        }
        if ($request->filled('subject_id')) {
            $query->whereHas('classSubject', fn($q) =>
                $q->where('subject_id', $request->subject_id)
            );
        }
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        $records  = $query->orderBy('date', 'desc')->get();
        $filename = 'attendance-report-' . now()->format('Y-m-d') . '.csv';

        // streamDownload sends the file directly without saving it to disk
        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');

            // Header row
            fputcsv($handle, ['Date', 'Student', 'Class', 'Subject', 'Status', 'Marked By']);

            // One row per attendance record
            foreach ($records as $record) {
                fputcsv($handle, [
                    $record->date->format('Y-m-d'),
                    $record->student->name,
                    $record->classSubject->schoolClass->name,
                    $record->classSubject->subject->name,
                    ucfirst($record->status),
                    $record->markedByTeacher->name ?? 'N/A',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
