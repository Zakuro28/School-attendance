{{-- admin/dashboard.blade.php — Admin overview page --}}
@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('subtitle', 'System overview for ' . now()->format('F j, Y'))

@section('content')

{{-- ── Stat Cards Row ──────────────────────────────────────────────────────── --}}
{{-- Each card gets data-animate="card" so anime.js staggers them in --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">

    <div class="card" data-animate="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Students</p>
        <p class="text-4xl font-bold text-indigo-600">{{ $totalStudents }}</p>
        <p class="text-xs text-slate-400 mt-1">enrolled students</p>
    </div>

    <div class="card" data-animate="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Teachers</p>
        <p class="text-4xl font-bold text-emerald-600">{{ $totalTeachers }}</p>
        <p class="text-xs text-slate-400 mt-1">active teachers</p>
    </div>

    <div class="card" data-animate="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Classes</p>
        <p class="text-4xl font-bold text-amber-600">{{ $totalClasses }}</p>
        <p class="text-xs text-slate-400 mt-1">homeroom classes</p>
    </div>

    <div class="card" data-animate="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Subjects</p>
        <p class="text-4xl font-bold text-violet-600">{{ $totalSubjects }}</p>
        <p class="text-xs text-slate-400 mt-1">active subjects</p>
    </div>

</div>

{{-- ── Quick Action Cards ───────────────────────────────────────────────────── --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <div class="card" data-animate="card">
        <h2 class="text-sm font-semibold text-slate-700 mb-3">User Management</h2>
        <p class="text-sm text-slate-500 mb-4">Add teachers and students, assign roles.</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.users.index') }}" class="btn-primary">View Users</a>
            <a href="{{ route('admin.users.create') }}" class="btn-secondary">+ Add User</a>
        </div>
    </div>

    <div class="card" data-animate="card">
        <h2 class="text-sm font-semibold text-slate-700 mb-3">Class Setup</h2>
        <p class="text-sm text-slate-500 mb-4">Manage classes, subjects, and teacher assignments.</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.classes.index') }}" class="btn-primary">Classes</a>
            <a href="{{ route('admin.assignments.index') }}" class="btn-secondary">Assignments</a>
        </div>
    </div>

    <div class="card" data-animate="card">
        <h2 class="text-sm font-semibold text-slate-700 mb-3">Attendance Reports</h2>
        <p class="text-sm text-slate-500 mb-4">View and export attendance data for any class or date range.</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.reports.index') }}" class="btn-primary">View Reports</a>
        </div>
    </div>

</div>

{{-- ── Recent Attendance Records ────────────────────────────────────────────── --}}
<div class="card">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-sm font-semibold text-slate-700">Recent Attendance Records</h2>
        <a href="{{ route('admin.reports.index') }}" class="text-xs text-indigo-600 hover:underline">View all</a>
    </div>

    @if($recentAttendance->isEmpty())
        <p class="text-sm text-slate-400 text-center py-6">No attendance records yet.</p>
    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentAttendance as $record)
                    {{-- data-animate="row" triggers the staggered slide-in --}}
                    <tr data-animate="row">
                        <td class="text-slate-500">{{ $record->date->format('M j, Y') }}</td>
                        <td class="font-medium">{{ $record->student->name }}</td>
                        <td>{{ $record->classSubject->subject->name }}</td>
                        <td>{{ $record->classSubject->schoolClass->name }}</td>
                        <td>
                            {{-- Colour-coded status badge --}}
                            @php
                                $badge = match($record->status) {
                                    'present' => 'bg-green-100 text-green-700',
                                    'absent'  => 'bg-red-100 text-red-700',
                                    'late'    => 'bg-amber-100 text-amber-700',
                                };
                            @endphp
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                {{ ucfirst($record->status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

@endsection
