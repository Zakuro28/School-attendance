<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

// ─── AssignmentController ─────────────────────────────────────────────────────
// Manages which teacher teaches which subject to which class.
// Each row in class_subjects is one "assignment".
// ─────────────────────────────────────────────────────────────────────────────

class AssignmentController extends Controller
{
    public function index()
    {
        $assignments = ClassSubject::with(['schoolClass', 'subject', 'teacher'])
                                   ->orderBy('school_class_id')
                                   ->get();

        return view('admin.assignments.index', compact('assignments'));
    }

    public function create()
    {
        return view('admin.assignments.create', [
            'classes'  => SchoolClass::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'teachers' => User::where('role', 'teacher')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'subject_id'      => 'required|exists:subjects,id',
            'teacher_id'      => 'required|exists:users,id',
        ]);

        // Prevent assigning the same subject to the same class twice
        $exists = ClassSubject::where([
            'school_class_id' => $request->school_class_id,
            'subject_id'      => $request->subject_id,
        ])->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors(['subject_id' => 'This subject is already assigned to that class.']);
        }

        ClassSubject::create($request->only(['school_class_id', 'subject_id', 'teacher_id']));

        return redirect()->route('admin.assignments.index')
                         ->with('success', 'Assignment created successfully.');
    }

    public function show(ClassSubject $assignment)
    {
        return redirect()->route('admin.assignments.index');
    }

    public function edit(ClassSubject $assignment)
    {
        return view('admin.assignments.edit', [
            'assignment' => $assignment->load(['schoolClass', 'subject', 'teacher']),
            'teachers'   => User::where('role', 'teacher')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, ClassSubject $assignment)
    {
        $request->validate([
            'teacher_id' => 'required|exists:users,id',
        ]);

        // Only allow changing the teacher (class + subject are fixed once assigned)
        $assignment->update(['teacher_id' => $request->teacher_id]);

        return redirect()->route('admin.assignments.index')
                         ->with('success', 'Teacher updated for this assignment.');
    }

    public function destroy(ClassSubject $assignment)
    {
        $assignment->delete();
        return redirect()->route('admin.assignments.index')
                         ->with('success', 'Assignment removed.');
    }
}
