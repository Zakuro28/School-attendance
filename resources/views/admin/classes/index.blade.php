@extends('layouts.app')
@section('title', 'Classes')
@section('subtitle', 'Homeroom classes')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.classes.create') }}" class="btn-primary">+ New Class</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr><th>Class Name</th><th>Enrolled Students</th><th>Actions</th></tr>
        </thead>
        <tbody>
            @forelse($classes as $class)
                <tr data-animate="row">
                    <td class="font-medium">{{ $class->name }}</td>
                    <td class="text-slate-500">{{ $class->enrollments_count }} student(s)</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.classes.edit', $class) }}" class="text-indigo-600 hover:underline text-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.classes.destroy', $class) }}"
                                  onsubmit="return confirm('Delete class {{ $class->name }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-slate-400 py-8">No classes yet. Create one to get started.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
