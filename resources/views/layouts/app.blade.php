{{-- ─────────────────────────────────────────────────────────────────────────
     layouts/app.blade.php — Main page layout used by EVERY page in the app.

     HOW TO USE in a child view:
       @extends('layouts.app')
       @section('title', 'Page Title')
       @section('content')
           <p>Your page content here</p>
       @endsection

     ANIMATIONS: Add data-animate="card", "row", "field", etc. to elements
     in your views — animations.js will pick them up automatically.
──────────────────────────────────────────────────────────────────────────── --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Page title: "Dashboard — School Attendance" --}}
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>

    {{-- Vite compiles Tailwind CSS + app.js (which includes anime.js) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 min-h-screen font-sans antialiased">

    {{-- ──────────────────────────────────────────────────────────────────────
         TOP NAVIGATION BAR
         Shows different links depending on the logged-in user's role.
    ────────────────────────────────────────────────────────────────────────── --}}
    <nav class="bg-indigo-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                {{-- App name / logo on the left --}}
                <a href="{{ route('home') }}"
                   class="text-white text-lg font-bold tracking-wide hover:text-indigo-200 transition-colors">
                    School Attendance
                </a>

                {{-- Navigation links — only shown when logged in --}}
                @auth
                <div class="flex items-center gap-1">

                    {{-- ── ADMIN NAVIGATION ─────────────────────────────── --}}
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'nav-link-active' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.users.index') }}"
                           class="nav-link {{ request()->routeIs('admin.users.*') ? 'nav-link-active' : '' }}">
                            Users
                        </a>
                        <a href="{{ route('admin.classes.index') }}"
                           class="nav-link {{ request()->routeIs('admin.classes.*') ? 'nav-link-active' : '' }}">
                            Classes
                        </a>
                        <a href="{{ route('admin.subjects.index') }}"
                           class="nav-link {{ request()->routeIs('admin.subjects.*') ? 'nav-link-active' : '' }}">
                            Subjects
                        </a>
                        <a href="{{ route('admin.assignments.index') }}"
                           class="nav-link {{ request()->routeIs('admin.assignments.*') ? 'nav-link-active' : '' }}">
                            Assignments
                        </a>
                        <a href="{{ route('admin.enrollments.index') }}"
                           class="nav-link {{ request()->routeIs('admin.enrollments.*') ? 'nav-link-active' : '' }}">
                            Enrollments
                        </a>
                        <a href="{{ route('admin.reports.index') }}"
                           class="nav-link {{ request()->routeIs('admin.reports.*') ? 'nav-link-active' : '' }}">
                            Reports
                        </a>

                    {{-- ── TEACHER NAVIGATION ───────────────────────────── --}}
                    @elseif(auth()->user()->role === 'teacher')
                        <a href="{{ route('teacher.dashboard') }}"
                           class="nav-link {{ request()->routeIs('teacher.dashboard') ? 'nav-link-active' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('teacher.attendance.mark') }}"
                           class="nav-link {{ request()->routeIs('teacher.attendance.mark') ? 'nav-link-active' : '' }}">
                            Mark Attendance
                        </a>
                        <a href="{{ route('teacher.attendance.history') }}"
                           class="nav-link {{ request()->routeIs('teacher.attendance.history') ? 'nav-link-active' : '' }}">
                            History
                        </a>

                    {{-- ── STUDENT NAVIGATION ───────────────────────────── --}}
                    @elseif(auth()->user()->role === 'student')
                        <a href="{{ route('student.dashboard') }}"
                           class="nav-link {{ request()->routeIs('student.dashboard') ? 'nav-link-active' : '' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('student.attendance.index') }}"
                           class="nav-link {{ request()->routeIs('student.attendance.*') ? 'nav-link-active' : '' }}">
                            My Attendance
                        </a>
                    @endif

                    {{-- User info + logout (shown for all roles) --}}
                    <span class="ml-3 text-indigo-300 text-sm hidden sm:block">
                        {{ auth()->user()->name }}
                        <span class="text-indigo-400 text-xs">({{ ucfirst(auth()->user()->role) }})</span>
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="ml-2 bg-indigo-800 hover:bg-indigo-900 text-white text-sm px-3 py-1.5 rounded-md transition-colors">
                            Logout
                        </button>
                    </form>

                </div>
                @endauth

            </div>
        </div>
    </nav>

    {{-- ──────────────────────────────────────────────────────────────────────
         PAGE HEADER — shows the page title passed from each view
    ────────────────────────────────────────────────────────────────────────── --}}
    <header class="bg-white border-b border-slate-200" data-animate="header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <h1 class="text-2xl font-bold text-slate-800">
                @yield('title', 'Dashboard')
            </h1>
            @hasSection('subtitle')
                <p class="mt-1 text-sm text-slate-500">@yield('subtitle')</p>
            @endif
        </div>
    </header>

    {{-- ──────────────────────────────────────────────────────────────────────
         MAIN CONTENT AREA
    ────────────────────────────────────────────────────────────────────────── --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Flash success message (e.g. "User created successfully") --}}
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl text-sm font-medium"
                 data-animate="flash">
                {{ session('success') }}
            </div>
        @endif

        {{-- Flash error message --}}
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-sm font-medium"
                 data-animate="flash">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>
