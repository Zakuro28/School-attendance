@extends('layouts.app')
@section('title', 'Subjects')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.subjects.create') }}" class="btn-primary">+ New Subject</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr><th>Subject Name</th><th>Assigned to Classes</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($subjects as $subject)
                <tr data-animate="row">
                    <td class="font-medium">{{ $subject->name }}</td>
                    <td class="text-slate-500">{{ $subject->class_subjects_count }} class(es)</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.subjects.edit', $subject) }}" class="text-indigo-600 hover:underline text-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.subjects.destroy', $subject) }}"
                                  onsubmit="return confirm('Delete subject {{ $subject->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-slate-400 py-8">No subjects yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
