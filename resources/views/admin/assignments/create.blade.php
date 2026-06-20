@extends('layouts.app')
@section('title', 'New Assignment')
@section('subtitle', 'Assign a teacher to teach a subject to a specific class')

@section('content')
<div class="max-w-md">
    <div class="card">
        <form method="POST" action="{{ route('admin.assignments.store') }}">
            @csrf
            <div class="space-y-5">

                <div data-animate="field">
                    <label class="form-label">Class <span class="text-red-500">*</span></label>
                    <select name="school_class_id" class="form-select">
                        <option value="">Select a class…</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('school_class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('school_class_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div data-animate="field">
                    <label class="form-label">Subject <span class="text-red-500">*</span></label>
                    <select name="subject_id" class="form-select">
                        <option value="">Select a subject…</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                {{ $subject->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('subject_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div data-animate="field">
                    <label class="form-label">Teacher <span class="text-red-500">*</span></label>
                    <select name="teacher_id" class="form-select">
                        <option value="">Select a teacher…</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>

            </div>
            <div class="flex gap-3 mt-6" data-animate="field">
                <button type="submit" class="btn-primary">Create Assignment</button>
                <a href="{{ route('admin.assignments.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
