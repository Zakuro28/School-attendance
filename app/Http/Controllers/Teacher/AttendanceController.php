<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use App\Models\ClassSubject;
use App\Models\User;
use Illuminate\Http\Request;

// ─── Teacher AttendanceController ────────────────────────────────────────────
// Handles the attendance marking workflow:
//   1. Teacher picks a class-subject and a date (GET mark)
//   2. The form shows all enrolled students for that class
//   3. Teacher ticks present/absent/late for each and submits (POST store)
//   4. Teacher can view their past submissions (GET history)
// ─────────────────────────────────────────────────────────────────────────────

class AttendanceController extends Controller
{
    // Show the attendance marking form
    public function mark(Request $request)
    {
        $teacher = auth()->user();

        // All class-subjects this teacher teaches
        $classSubjects = ClassSubject::with(['schoolClass', 'subject'])
                                     ->where('teacher_id', $teacher->id)
                                     ->get();

        $selectedClassSubject = null;
        $selectedDate         = null;
        $students             = collect();
        $existingRecords      = collect(); // keyed by student_id so the view can pre-fill

        // If the teacher has chosen a class-subject and date, load the student list
        if ($request->filled('class_subject_id') && $request->filled('date')) {
            // Security: confirm this class_subject belongs to this teacher
            $selectedClassSubject = ClassSubject::where('id', $request->class_subject_id)
                                                ->where('teacher_id', $teacher->id)
                                                ->with(['schoolClass', 'subject'])
                                                ->firstOrFail();

            $selectedDate = $request->date;

            // Find all students enrolled in this class
            $students = User::where('role', 'student')
                            ->whereHas('enrollment', fn($q) =>
                                $q->where('school_class_id', $selectedClassSubject->school_class_id)
                            )
                            ->orderBy('name')
                            ->get();

            // Load any existing records so the form can show previously saved statuses
            $existingRecords = AttendanceRecord::where('class_subject_id', $selectedClassSubject->id)
                                               ->where('date', $selectedDate)
                                               ->get()
                                               ->keyBy('student_id');
        }

        return view('teacher.attendance.mark', compact(
            'classSubjects', 'selectedClassSubject', 'selectedDate', 'students', 'existingRecords'
        ));
    }

    // Save the attendance records submitted by the teacher
    public function store(Request $request)
    {
        $request->validate([
            'class_subject_id'  => 'required|exists:class_subjects,id',
            'date'              => 'required|date',
            'attendance'        => 'required|array',
            'attendance.*'      => 'required|in:present,absent,late',
        ]);

        $teacher = auth()->user();

        // Security: verify this teacher owns this class-subject
        $classSubject = ClassSubject::where('id', $request->class_subject_id)
                                    ->where('teacher_id', $teacher->id)
                                    ->firstOrFail();

        // Save or update attendance for each student
        // updateOrCreate prevents duplicates (unique constraint is also on the DB)
        foreach ($request->attendance as $studentId => $status) {
            AttendanceRecord::updateOrCreate(
                [
                    'student_id'       => $studentId,
                    'class_subject_id' => $classSubject->id,
                    'date'             => $request->date,
                ],
                [
                    'status'    => $status,
                    'marked_by' => $teacher->id,
                ]
            );
        }

        // Redirect back to the same form so the teacher can see the saved records
        return redirect()
            ->route('teacher.attendance.mark', [
                'class_subject_id' => $request->class_subject_id,
                'date'             => $request->date,
            ])
            ->with('success', 'Attendance saved for ' . date('F j, Y', strtotime($request->date)) . '.');
    }

    // Show past attendance records submitted by this teacher
    public function history(Request $request)
    {
        $teacher = auth()->user();

        $records = AttendanceRecord::where('marked_by', $teacher->id)
                                   ->with(['student', 'classSubject.subject', 'classSubject.schoolClass'])
                                   ->orderBy('date', 'desc')
                                   ->paginate(30);

        return view('teacher.attendance.history', compact('records'));
    }
}
