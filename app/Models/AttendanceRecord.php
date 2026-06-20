<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ─── AttendanceRecord Model ───────────────────────────────────────────────────
// The core data record: one row per student, per class-subject, per date.
// Status can be: 'present', 'absent', or 'late'.
//
// The unique constraint (student_id, class_subject_id, date) in the migration
// prevents a student being marked twice for the same session on the same day.
// ─────────────────────────────────────────────────────────────────────────────

class AttendanceRecord extends Model
{
    protected $fillable = [
        'student_id',       // references users.id (role = 'student')
        'class_subject_id', // references class_subjects.id
        'date',             // YYYY-MM-DD format
        'status',           // 'present', 'absent', or 'late'
        'marked_by',        // references users.id (role = 'teacher')
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date', // automatically casts to a Carbon date object
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    // The student this record belongs to
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // The class-subject session this record is for
    public function classSubject()
    {
        return $this->belongsTo(ClassSubject::class);
    }

    // The teacher who submitted this attendance record
    public function markedByTeacher()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }
}
