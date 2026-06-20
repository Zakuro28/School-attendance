@extends('layouts.app')
@section('title', 'My Attendance')
@section('subtitle', 'Full history grouped by subject')

@section('content')

@if($records->isEmpty())
    <div class="card text-center py-12 text-slate-400">
        No attendance records yet.
    </div>
@else
    @foreach($records as $subjectName => $subjectRecords)
        <div class="card mb-6">
            {{-- Subject name as section header --}}
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-slate-800">{{ $subjectName }}</h2>
                @php
                    $total   = $subjectRecords->count();
                    $present = $subjectRecords->where('status', 'present')->count();
                    $pct     = $total > 0 ? round(($present / $total) * 100) : 0;
                    $color   = $pct >= 80 ? 'text-green-700' : ($pct >= 60 ? 'text-amber-600' : 'text-red-600');
                @endphp
                <span class="text-sm font-bold {{ $color }}">{{ $pct }}% attendance</span>
            </div>

            <table class="data-table">
                <thead>
                    <tr><th>Date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach($subjectRecords as $record)
                        @php
                            $badge = match($record->status) {
                                'present' => 'bg-green-100 text-green-700',
                                'absent'  => 'bg-red-100 text-red-700',
                                'late'    => 'bg-amber-100 text-amber-700',
                            };
                        @endphp
                        <tr data-animate="row">
                            <td class="text-slate-600">{{ $record->date->format('l, F j, Y') }}</td>
                            <td>
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $badge }}">
                                    {{ ucfirst($record->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach
@endif

@endsection
