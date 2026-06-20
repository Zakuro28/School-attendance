@extends('layouts.app')
@section('title', 'Teacher Dashboard')
@section('subtitle', 'Welcome, ' . auth()->user()->name . ' — ' . now()->format('l, F j, Y'))

@section('content')

{{-- Summary: how many sessions marked today --}}
<div class="grid grid-cols-2 gap-4 mb-8">
    <div class="card" data-animate="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Your Assignments</p>
        <p class="text-4xl font-bold text-indigo-600">{{ $assignments->count() }}</p>
        <p class="text-xs text-slate-400 mt-1">class-subject sessions</p>
    </div>
    <div class="card" data-animate="card">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Marked Today</p>
        <p class="text-4xl font-bold text-emerald-600">{{ $markedToday }}</p>
        <p class="text-xs text-slate-400 mt-1">of {{ $assignments->count() }} sessions</p>
    </div>
</div>

{{-- List of assignments with quick "Mark" links --}}
<div class="card" data-animate="card">
    <h2 class="text-sm font-semibold text-slate-700 mb-4">Your Class-Subject Assignments</h2>

    @if($assignments->isEmpty())
        <p class="text-sm text-slate-400 text-center py-6">
            You have no assigned classes yet. Ask your admin to assign you to a class and subject.
        </p>
    @else
        <div class="space-y-3">
            @foreach($assignments as $cs)
                <div class="flex justify-between items-center p-4 bg-slate-50 rounded-xl" data-animate="row">
                    <div>
                        <p class="font-medium text-slate-800">{{ $cs->subject->name }}</p>
                        <p class="text-sm text-slate-500">{{ $cs->schoolClass->name }}</p>
                    </div>
                    {{-- Quick link to mark attendance for today --}}
                    <a href="{{ route('teacher.attendance.mark', ['class_subject_id' => $cs->id, 'date' => $today]) }}"
                       class="btn-primary text-xs">
                        Mark Today
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>

@endsection
