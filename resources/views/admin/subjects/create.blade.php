@extends('layouts.app')
@section('title', 'New Subject')

@section('content')
<div class="max-w-md">
    <div class="card">
        <form method="POST" action="{{ route('admin.subjects.store') }}">
            @csrf
            <div data-animate="field">
                <label class="form-label">Subject Name <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}"
                       class="form-input" placeholder="e.g. Mathematics" autofocus>
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3 mt-5" data-animate="field">
                <button type="submit" class="btn-primary">Create Subject</button>
                <a href="{{ route('admin.subjects.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
