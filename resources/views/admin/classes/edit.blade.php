@extends('layouts.app')
@section('title', 'Edit Class')

@section('content')
<div class="max-w-md">
    <div class="card">
        <form method="POST" action="{{ route('admin.classes.update', $schoolClass) }}">
            @csrf @method('PATCH')
            <div class="space-y-4">
                <div data-animate="field">
                    <label class="form-label">Class Name</label>
                    <input type="text" name="name" value="{{ old('name', $schoolClass->name) }}"
                           class="form-input">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex gap-3 mt-5" data-animate="field">
                <button type="submit" class="btn-primary">Save</button>
                <a href="{{ route('admin.classes.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
