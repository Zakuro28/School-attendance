<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

// ─── Admin UserController ─────────────────────────────────────────────────────
// Handles creating, viewing, editing, and deleting user accounts.
// Only Admin users can access these routes (enforced by the 'role:admin' middleware).
// ─────────────────────────────────────────────────────────────────────────────

class UserController extends Controller
{
    // List all users, with optional role filter
    public function index(Request $request)
    {
        $query = User::orderBy('role')->orderBy('name');

        // Filter by role if the URL has ?role=teacher etc.
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    // Show the "Create User" form
    public function create()
    {
        return view('admin.users.create');
    }

    // Save the new user to the database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed', // 'confirmed' checks password_confirmation field
            'role'     => 'required|in:admin,teacher,student',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        return redirect()->route('admin.users.index')
                         ->with('success', "Account for {$validated['name']} created successfully.");
    }

    // We don't have a separate show page — redirect to edit
    public function show(User $user)
    {
        return redirect()->route('admin.users.edit', $user);
    }

    // Show the "Edit User" form
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    // Save changes to an existing user
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'  => 'required|in:admin,teacher,student',
            // Password is optional on update — only change it if a new one is provided
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name  = $validated['name'];
        $user->email = $validated['email'];
        $user->role  = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.users.index')
                         ->with('success', "{$user->name}'s account updated.");
    }

    // Delete a user account (cascade removes their enrollments + attendance)
    public function destroy(User $user)
    {
        // Prevent admin from deleting their own account
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
                         ->with('success', "{$name}'s account deleted.");
    }
}
