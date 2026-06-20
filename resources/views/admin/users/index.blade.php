@extends('layouts.app')
@section('title', 'Users')
@section('subtitle', 'All Admin, Teacher, and Student accounts')

@section('content')

{{-- Header row: title + Create button --}}
<div class="flex justify-between items-center mb-6">
    {{-- Role filter tabs --}}
    <div class="flex gap-2">
        @foreach(['all' => 'All', 'admin' => 'Admins', 'teacher' => 'Teachers', 'student' => 'Students'] as $val => $label)
            <a href="{{ $val === 'all' ? route('admin.users.index') : route('admin.users.index', ['role' => $val]) }}"
               class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors
                      {{ (request('role') === $val || ($val === 'all' && !request('role')))
                         ? 'bg-indigo-600 text-white'
                         : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-50' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn-primary">+ New User</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr data-animate="row">
                    <td class="font-medium text-slate-900">{{ $user->name }}</td>
                    <td class="text-slate-500">{{ $user->email }}</td>
                    <td>
                        @php
                            $roleColor = match($user->role) {
                                'admin'   => 'bg-indigo-100 text-indigo-700',
                                'teacher' => 'bg-emerald-100 text-emerald-700',
                                'student' => 'bg-blue-100 text-blue-700',
                            };
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $roleColor }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="text-slate-400 text-xs">{{ $user->created_at->format('M j, Y') }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="text-indigo-600 hover:underline text-sm">Edit</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('Delete {{ $user->name }}? This cannot be undone.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline text-sm">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-slate-400 py-8">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">{{ $users->links() }}</div>
</div>

@endsection
