@extends('layouts.app')
@section('title', 'New Class')

@section('content')
<div class="max-w-md">
    <div class="card">
        <form method="POST" action="{{ route('admin.classes.store') }}">
            @csrf
            <div class="space-y-4">
                <div data-animate="field">
                    <label class="form-label">Class Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-input" placeholder="e.g. Grade 7-A" autofocus>
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="flex gap-3 mt-5" data-animate="field">
                <button type="submit" class="btn-primary">Create Class</button>
                <a href="{{ route('admin.classes.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
