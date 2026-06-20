@extends('layouts.app')
@section('title', 'Attendance Reports')
@section('subtitle', 'Filter attendance data by class, subject, and date range')

@section('content')

{{-- ── Filter Form ──────────────────────────────────────────────────────────── --}}
<div class="card mb-6">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <div>
            <label class="form-label">Class</label>
            <select name="class_id" class="form-select">
                <option value="">All Classes</option>
                @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                        {{ $class->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label">Subject</label>
            <select name="subject_id" class="form-select">
                <option value="">All Subjects</option>
                @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ request('subject_id') == $subject->id ? 'selected' : '' }}>
                        {{ $subject->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="form-label">From Date</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input">
        </div>

        <div>
            <label class="form-label">To Date</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input">
        </div>

        <div class="col-span-2 md:col-span-4 flex gap-3">
            <button type="submit" class="btn-primary">Apply Filter</button>
            <a href="{{ route('admin.reports.index') }}" class="btn-secondary">Clear</a>
            {{-- Export passes the same filter params so you get exactly what's on screen --}}
            <a href="{{ route('admin.reports.export', request()->query()) }}"
               class="btn-secondary ml-auto">
                Export CSV
            </a>
        </div>

    </form>
</div>

{{-- ── Summary Table ────────────────────────────────────────────────────────── --}}
@if($summary->isEmpty())
    <div class="card text-center py-12 text-slate-400">
        No attendance records match the selected filters.
    </div>
@else
    <div class="card">
        <p class="text-xs text-slate-400 mb-4">Showing {{ $summary->count() }} student-subject combinations.</p>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Class</th>
                    <th>Subject</th>
                    <th class="text-green-700">Present</th>
                    <th class="text-red-600">Absent</th>
                    <th class="text-amber-600">Late</th>
                    <th>Total</th>
                    <th>Attendance %</th>
                </tr>
            </thead>
            <tbody>
                @foreach($summary as $row)
                    <tr data-animate="row">
                        <td class="font-medium">{{ $row['student_name'] }}</td>
                        <td class="text-slate-500">{{ $row['class_name'] }}</td>
                        <td>{{ $row['subject_name'] }}</td>
                        <td class="text-green-700 font-medium">{{ $row['present'] }}</td>
                        <td class="text-red-600 font-medium">{{ $row['absent'] }}</td>
                        <td class="text-amber-600 font-medium">{{ $row['late'] }}</td>
                        <td class="text-slate-500">{{ $row['total'] }}</td>
                        <td>
                            {{-- Color the percentage based on how good the attendance is --}}
                            @php
                                $pct = $row['percentage'];
                                $color = $pct >= 80 ? 'text-green-700' : ($pct >= 60 ? 'text-amber-600' : 'text-red-600');
                            @endphp
                            <span class="font-bold {{ $color }}">{{ $pct }}%</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
