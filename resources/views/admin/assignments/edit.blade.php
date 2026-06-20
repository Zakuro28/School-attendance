@extends('layouts.app')
@section('title', 'Change Teacher')
@section('subtitle', $assignment->schoolClass->name . ' — ' . $assignment->subject->name)

@section('content')
<div class="max-w-md">
    <div class="card">
        <form method="POST" action="{{ route('admin.assignments.update', $assignment) }}">
            @csrf @method('PATCH')
            <div data-animate="field">
                <label class="form-label">Teacher</label>
                <select name="teacher_id" class="form-select">
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}"
                            {{ old('teacher_id', $assignment->teacher_id) == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>
                @error('teacher_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3 mt-5" data-animate="field">
                <button type="submit" class="btn-primary">Save</button>
                <a href="{{ route('admin.assignments.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
