@extends('layouts.app')
@section('title', 'Edit Subject')

@section('content')
<div class="max-w-md">
    <div class="card">
        <form method="POST" action="{{ route('admin.subjects.update', $subject) }}">
            @csrf @method('PATCH')
            <div data-animate="field">
                <label class="form-label">Subject Name</label>
                <input type="text" name="name" value="{{ old('name', $subject->name) }}" class="form-input">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3 mt-5" data-animate="field">
                <button type="submit" class="btn-primary">Save</button>
                <a href="{{ route('admin.subjects.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
