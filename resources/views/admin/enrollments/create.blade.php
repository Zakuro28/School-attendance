@extends('layouts.app')
@section('title', 'Enroll Student')

@section('content')
<div class="max-w-md">
    <div class="card">
        <form method="POST" action="{{ route('admin.enrollments.store') }}">
            @csrf
            <div class="space-y-5">
                <div data-animate="field">
                    <label class="form-label">Student <span class="text-red-500">*</span></label>
                    <select name="user_id" class="form-select">
                        <option value="">Select a student…</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('user_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                    @if($students->isEmpty())
                        <p class="form-error">All students are already enrolled. Create a new student first.</p>
                    @endif
                    @error('user_id') <p class="form-error">{{ $message }}</p> @enderror
                </div>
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
            </div>
            <div class="flex gap-3 mt-6" data-animate="field">
                <button type="submit" class="btn-primary">Enroll</button>
                <a href="{{ route('admin.enrollments.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
