@extends('layouts.app')
@section('title', 'My Dashboard')
@section('subtitle', 'Welcome, ' . auth()->user()->name .
    ($enrollment ? ' — ' . $enrollment->schoolClass->name : ''))

@section('content')

{{-- ── Attendance Summary Per Subject ──────────────────────────────────────── --}}
@if($summary->isEmpty())
    <div class="card text-center py-12 text-slate-400">
        No attendance records yet. Your teacher hasn't marked any sessions yet.
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        @foreach($summary as $row)
            <div class="card" data-animate="card">
                <p class="text-sm font-semibold text-slate-700 mb-1">{{ $row['subject'] }}</p>

                {{-- Progress bar showing attendance percentage --}}
                <div class="w-full bg-slate-100 rounded-full h-2 mb-2">
                    <div class="h-2 rounded-full
                        {{ $row['percentage'] >= 80 ? 'bg-green-500' : ($row['percentage'] >= 60 ? 'bg-amber-400' : 'bg-red-500') }}"
                         data-animate="progress-bar"
                         data-width="{{ $row['percentage'] }}">
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <div class="flex gap-3 text-xs text-slate-500">
                        <span class="text-green-700 font-medium">{{ $row['present'] }} present</span>
                        <span class="text-red-500">{{ $row['absent'] }} absent</span>
                        <span class="text-amber-500">{{ $row['late'] }} late</span>
                    </div>
                    <span class="text-lg font-bold
                        {{ $row['percentage'] >= 80 ? 'text-green-700' : ($row['percentage'] >= 60 ? 'text-amber-600' : 'text-red-600') }}">
                        {{ $row['percentage'] }}%
                    </span>
                </div>
            </div>
        @endforeach
    </div>
@endif

{{-- ── Recent Records ───────────────────────────────────────────────────────── --}}
<div class="card">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-sm font-semibold text-slate-700">Recent Attendance</h2>
        <a href="{{ route('student.attendance.index') }}" class="text-xs text-indigo-600 hover:underline">View all</a>
    </div>

    @forelse($recent as $record)
        <div class="flex justify-between items-center py-2 border-b border-slate-100 last:border-0" data-animate="row">
            <div>
                <p class="text-sm font-medium text-slate-800">{{ $record->classSubject->subject->name }}</p>
                <p class="text-xs text-slate-400">{{ $record->date->format('M j, Y') }}</p>
            </div>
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
        </div>
    @empty
        <p class="text-sm text-slate-400 text-center py-4">No recent records.</p>
    @endforelse
</div>

@endsection
