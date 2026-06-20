@extends('layouts.app')
@section('title', 'Mark Attendance')
@section('subtitle', 'Select a class-subject and date, then mark each student')

@section('content')

{{-- ── Step 1: Select class-subject and date ───────────────────────────────── --}}
<div class="card mb-6">
    <h2 class="text-sm font-semibold text-slate-600 mb-4">1. Select Session</h2>
    {{-- This form submits via GET so filters stay in the URL --}}
    <form method="GET" action="{{ route('teacher.attendance.mark') }}" class="flex flex-wrap gap-4 items-end">

        <div class="flex-1 min-w-48">
            <label class="form-label">Class & Subject</label>
            <select name="class_subject_id" class="form-select" required>
                <option value="">Select one…</option>
                @foreach($classSubjects as $cs)
                    <option value="{{ $cs->id }}"
                        {{ $selectedClassSubject?->id == $cs->id ? 'selected' : '' }}>
                        {{ $cs->schoolClass->name }} — {{ $cs->subject->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex-1 min-w-40">
            <label class="form-label">Date</label>
            {{-- Default to today's date --}}
            <input type="date" name="date" value="{{ $selectedDate ?? now()->format('Y-m-d') }}"
                   max="{{ now()->format('Y-m-d') }}" class="form-input" required>
        </div>

        <button type="submit" class="btn-primary">Load Students</button>
    </form>
</div>

{{-- ── Step 2: Mark each student (only shown after session is selected) ──────── --}}
@if($selectedClassSubject && $selectedDate)
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h2 class="text-sm font-semibold text-slate-700">
                    2. Mark Attendance — {{ $selectedClassSubject->schoolClass->name }},
                    {{ $selectedClassSubject->subject->name }}
                </h2>
                <p class="text-xs text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($selectedDate)->format('l, F j, Y') }}</p>
            </div>
            <span class="text-xs text-slate-500">{{ $students->count() }} student(s)</span>
        </div>

        @if($students->isEmpty())
            <p class="text-slate-400 text-sm text-center py-6">
                No students are enrolled in {{ $selectedClassSubject->schoolClass->name }}.
                Ask the admin to add enrollments.
            </p>
        @else
            <form method="POST" action="{{ route('teacher.attendance.store') }}">
                @csrf
                {{-- Hidden fields pass the session info along with the attendance data --}}
                <input type="hidden" name="class_subject_id" value="{{ $selectedClassSubject->id }}">
                <input type="hidden" name="date" value="{{ $selectedDate }}">

                <div class="space-y-2 mb-6">
                    @foreach($students as $student)
                        {{-- Get any previously saved status for this student today --}}
                        @php $saved = $existingRecords[$student->id] ?? null; @endphp

                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 hover:bg-slate-100 transition-colors"
                             data-animate="attendance-row">

                            <span class="font-medium text-slate-800 text-sm">{{ $student->name }}</span>

                            {{-- Present / Absent / Late radio buttons --}}
                            <div class="flex gap-4">
                                @foreach(['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late'] as $value => $label)
                                    @php
                                        $isChecked = ($saved && $saved->status === $value) ||
                                                     (!$saved && $value === 'present'); // default to present
                                        $color = match($value) {
                                            'present' => 'text-green-700',
                                            'absent'  => 'text-red-600',
                                            'late'    => 'text-amber-600',
                                        };
                                    @endphp
                                    <label class="flex items-center gap-1.5 cursor-pointer text-sm {{ $color }} font-medium">
                                        <input type="radio"
                                               name="attendance[{{ $student->id }}]"
                                               value="{{ $value }}"
                                               {{ $isChecked ? 'checked' : '' }}
                                               class="accent-current">
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="submit" class="btn-primary w-full py-3">
                    Save Attendance for {{ \Carbon\Carbon::parse($selectedDate)->format('M j, Y') }}
                </button>
            </form>
        @endif
    </div>
@endif

@endsection
