<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// ─── User Model ───────────────────────────────────────────────────────────────
// Every person who logs in is a User. The `role` column decides what they
// can see and do: 'admin', 'teacher', or 'student'.
// ─────────────────────────────────────────────────────────────────────────────

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // These fields can be mass-assigned (e.g. User::create([...]))
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',   // 'admin' | 'teacher' | 'student'
    ];

    // These fields are never returned in JSON responses (e.g. API output)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Convenience helpers ───────────────────────────────────────────────────

    // Returns true if this user is an admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Returns true if this user is a teacher
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    // Returns true if this user is a student
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    // A student belongs to one homeroom class (via the enrollments table)
    public function enrollment()
    {
        return $this->hasOne(Enrollment::class);
    }

    // A teacher is assigned to teach multiple class-subject combinations
    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class, 'teacher_id');
    }

    // A student has many attendance records (one per subject session per day)
    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class, 'student_id');
    }
}
