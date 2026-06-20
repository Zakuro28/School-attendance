@extends('layouts.app')
@section('title', 'Subject Assignments')
@section('subtitle', 'Which teacher teaches which subject to which class')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.assignments.create') }}" class="btn-primary">+ New Assignment</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr><th>Class</th><th>Subject</th><th>Teacher</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($assignments as $a)
                <tr data-animate="row">
                    <td class="font-medium">{{ $a->schoolClass->name }}</td>
                    <td>{{ $a->subject->name }}</td>
                    <td class="text-slate-600">{{ $a->teacher->name }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.assignments.edit', $a) }}" class="text-indigo-600 hover:underline text-sm">Change Teacher</a>
                            <form method="POST" action="{{ route('admin.assignments.destroy', $a) }}"
                                  onsubmit="return confirm('Remove this assignment?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-sm">Remove</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-slate-400 py-8">No assignments yet. Create one to let teachers mark attendance.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
