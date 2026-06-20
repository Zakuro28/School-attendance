@extends('layouts.app')
@section('title', 'Edit User')
@section('subtitle', 'Editing account for ' . $user->name)

@section('content')
<div class="max-w-xl">
    <div class="card">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PATCH')

            <div class="space-y-5">

                <div data-animate="field">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-input">
                    @error('name') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div data-animate="field">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-input">
                    @error('email') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div data-animate="field">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="admin"   {{ old('role', $user->role) === 'admin'   ? 'selected' : '' }}>Admin</option>
                        <option value="teacher" {{ old('role', $user->role) === 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Student</option>
                    </select>
                    @error('role') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                {{-- Password is optional — leave blank to keep current password --}}
                <div data-animate="field">
                    <label class="form-label">New Password <span class="text-slate-400 font-normal">(leave blank to keep current)</span></label>
                    <input type="password" name="password" class="form-input" placeholder="Minimum 8 characters">
                    @error('password') <p class="form-error">{{ $message }}</p> @enderror
                </div>

                <div data-animate="field">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-input">
                </div>

            </div>

            <div class="flex gap-3 mt-6" data-animate="field">
                <button type="submit" class="btn-primary">Save Changes</button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
