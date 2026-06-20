@extends('layouts.app')
@section('title', 'Attendance History')
@section('subtitle', 'Records you have submitted')

@section('content')

<div class="card">
    <table class="data-table">
        <thead>
            <tr><th>Date</th><th>Student</th><th>Class</th><th>Subject</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr data-animate="row">
                    <td class="text-slate-500">{{ $record->date->format('M j, Y') }}</td>
                    <td class="font-medium">{{ $record->student->name }}</td>
                    <td class="text-slate-500">{{ $record->classSubject->schoolClass->name }}</td>
                    <td>{{ $record->classSubject->subject->name }}</td>
                    <td>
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
            @empty
                <tr><td colspan="5" class="text-center text-slate-400 py-8">No records yet.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $records->links() }}</div>
</div>

@endsection
