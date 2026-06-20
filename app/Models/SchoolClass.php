<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ─── SchoolClass Model ────────────────────────────────────────────────────────
// Represents a homeroom class like "Grade 7-A".
// Note: we use "SchoolClass" instead of "Class" because "class" is a reserved
// word in PHP and cannot be used as a class name.
// ─────────────────────────────────────────────────────────────────────────────

class SchoolClass extends Model
{
    protected $fillable = ['name'];

    // ── Relationships ─────────────────────────────────────────────────────────

    // A class has many enrolled students (through the enrollments pivot table)
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // A class is assigned multiple subjects, each taught by a different teacher
    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }

    // Shortcut: get all student users enrolled in this class
    public function students()
    {
        return $this->hasManyThrough(
            User::class,
            Enrollment::class,
            'school_class_id', // FK on enrollments pointing to school_classes
            'id',              // FK on users
            'id',              // local key on school_classes
            'user_id'          // local key on enrollments
        );
    }
}
