<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// ─── Subject Model ────────────────────────────────────────────────────────────
// Represents an academic subject, e.g. "Mathematics" or "Science".
// A subject can be taught in many classes, each with a different teacher.
// ─────────────────────────────────────────────────────────────────────────────

class Subject extends Model
{
    protected $fillable = ['name'];

    // ── Relationships ─────────────────────────────────────────────────────────

    // A subject appears in many class-subject assignments across different classes
    public function classSubjects()
    {
        return $this->hasMany(ClassSubject::class);
    }
}
