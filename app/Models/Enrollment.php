<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ─── Enrollment Model ─────────────────────────────────────────────────────────
// Links a student to their homeroom class.
// Each student has exactly one enrollment row (enforced by a unique constraint
// on user_id in the migration).
// ─────────────────────────────────────────────────────────────────────────────

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',          // the student's user ID
        'school_class_id',  // the class they belong to
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    // The student this enrollment belongs to
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // The homeroom class the student is enrolled in
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
}
