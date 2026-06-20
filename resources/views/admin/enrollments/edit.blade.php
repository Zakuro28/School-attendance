@extends('layouts.app')
@section('title', 'Move Student to Different Class')
@section('subtitle', $enrollment->student->name)

@section('content')
<div class="max-w-md">
    <div class="card">
        <form method="POST" action="{{ route('admin.enrollments.update', $enrollment) }}">
            @csrf @method('PATCH')
            <div data-animate="field">
                <label class="form-label">Class</label>
                <select name="school_class_id" class="form-select">
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}"
                            {{ old('school_class_id', $enrollment->school_class_id) == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
                @error('school_class_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3 mt-5" data-animate="field">
                <button type="submit" class="btn-primary">Move Student</button>
                <a href="{{ route('admin.enrollments.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
