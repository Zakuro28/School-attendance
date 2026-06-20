@extends('layouts.app')
@section('title', 'Create User')
@section('subtitle', 'Add a new Admin, Teacher, or Student account')

@section('content')
<div class="max-w-xl">
    <div class="card">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="space-y-5">

                {{-- Name field --}}
                <div data-animate="field">
                    <label class="form-label">Full Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-input" placeholder="e.g. Maria Cruz" autofocus>
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Email field --}}
                <div data-animate="field">
                    <label class="form-label">Email Address <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-input" placeholder="e.g. maria@school.com">
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Role selector --}}
                <div data-animate="field">
                    <label class="form-label">Role <span class="text-red-500">*</span></label>
                    <select name="role" class="form-select">
                        <option value="">Select a role…</option>
                        <option value="admin"   {{ old('role') === 'admin'   ? 'selected' : '' }}>Admin</option>
                        <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="student" {{ old('role') === 'student' ? 'selected' : '' }}>Student</option>
                    </select>
                    @error('role') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Password --}}
                <div data-animate="field">
                    <label class="form-label">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" class="form-input"
                           placeholder="Minimum 8 characters">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Confirm password --}}
                <div data-animate="field">
                    <label class="form-label">Confirm Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" class="form-input">
                </div>

            </div>

            <div class="flex gap-3 mt-6" data-animate="field">
                <button type="submit" class="btn-primary">Create Account</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
