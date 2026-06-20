<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ─── ClassSubject Model ───────────────────────────────────────────────────────
// Connects a subject to a class and assigns a teacher to deliver it.
// Example: "Mr. Santos teaches Mathematics to Grade 7-A"
//
// Rows in this table are the "sessions" that teachers mark attendance for.
// ─────────────────────────────────────────────────────────────────────────────

class ClassSubject extends Model
{
    protected $fillable = [
        'school_class_id',
        'subject_id',
        'teacher_id',   // references users.id — must have role = 'teacher'
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    // The homeroom class this subject is taught in
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    // The subject being taught
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }

    // The teacher assigned to teach this subject to this class
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    // All attendance records taken for this class-subject combination
    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
