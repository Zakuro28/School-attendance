@extends('layouts.app')
@section('title', 'Enrollments')
@section('subtitle', 'Which student belongs to which class')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.enrollments.create') }}" class="btn-primary">+ Enroll Student</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr><th>Student</th><th>Class</th><th>Enrolled On</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($enrollments as $e)
                <tr data-animate="row">
                    <td class="font-medium">{{ $e->student->name }}</td>
                    <td>{{ $e->schoolClass->name }}</td>
                    <td class="text-slate-400 text-xs">{{ $e->created_at->format('M j, Y') }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.enrollments.edit', $e) }}" class="text-indigo-600 hover:underline text-sm">Move Class</a>
                            <form method="POST" action="{{ route('admin.enrollments.destroy', $e) }}"
                                  onsubmit="return confirm('Unenroll {{ $e->student->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-sm">Unenroll</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-slate-400 py-8">No students enrolled yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
