<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'schoolClass'])
                                 ->orderBy('school_class_id')
                                 ->get();

        return view('admin.enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        // Only show students who are not yet enrolled
        $unenrolledStudents = User::where('role', 'student')
                                  ->whereDoesntHave('enrollment')
                                  ->orderBy('name')
                                  ->get();

        return view('admin.enrollments.create', [
            'students' => $unenrolledStudents,
            'classes'  => SchoolClass::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'school_class_id' => 'required|exists:school_classes,id',
        ]);

        // updateOrCreate handles re-enrolling a student in a different class
        Enrollment::updateOrCreate(
            ['user_id' => $request->user_id],
            ['school_class_id' => $request->school_class_id]
        );

        $student = User::find($request->user_id);

        return redirect()->route('admin.enrollments.index')
                         ->with('success', "{$student->name} enrolled successfully.");
    }

    public function show(Enrollment $enrollment)
    {
        return redirect()->route('admin.enrollments.index');
    }

    public function edit(Enrollment $enrollment)
    {
        return view('admin.enrollments.edit', [
            'enrollment' => $enrollment->load(['student', 'schoolClass']),
            'classes'    => SchoolClass::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
        ]);

        $enrollment->update(['school_class_id' => $request->school_class_id]);

        return redirect()->route('admin.enrollments.index')
                         ->with('success', 'Enrollment updated.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $name = $enrollment->student->name;
        $enrollment->delete();
        return redirect()->route('admin.enrollments.index')
                         ->with('success', "{$name} unenrolled.");
    }
}
