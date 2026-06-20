<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\ClassSubject;
use App\Models\Enrollment;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

// ─── DatabaseSeeder ───────────────────────────────────────────────────────────
// Creates demo data so you can log in and try everything immediately.
//
// Run with:  php artisan migrate:fresh --seed
//
// Demo accounts (all passwords: "password"):
//   admin@school.com     → Admin
//   santos@school.com    → Teacher (Mathematics, Science for Grade 7-A)
//   reyes@school.com     → Teacher (English for Grade 7-A + Grade 8-B)
//   maria@school.com     → Student (Grade 7-A)
//   juan@school.com      → Student (Grade 7-A)
//   ana@school.com       → Student (Grade 8-B)
// ─────────────────────────────────────────────────────────────────────────────

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Users ──────────────────────────────────────────────────────────

        $admin = User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@school.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $teacherSantos = User::create([
            'name'     => 'Mr. Santos',
            'email'    => 'santos@school.com',
            'password' => Hash::make('password'),
            'role'     => 'teacher',
        ]);

        $teacherReyes = User::create([
            'name'     => 'Ms. Reyes',
            'email'    => 'reyes@school.com',
            'password' => Hash::make('password'),
            'role'     => 'teacher',
        ]);

        $studentMaria = User::create([
            'name'     => 'Maria Cruz',
            'email'    => 'maria@school.com',
            'password' => Hash::make('password'),
            'role'     => 'student',
        ]);

        $studentJuan = User::create([
            'name'     => 'Juan Dela Cruz',
            'email'    => 'juan@school.com',
            'password' => Hash::make('password'),
            'role'     => 'student',
        ]);

        $studentAna = User::create([
            'name'     => 'Ana Reyes',
            'email'    => 'ana@school.com',
            'password' => Hash::make('password'),
            'role'     => 'student',
        ]);

        // ── 2. Classes ────────────────────────────────────────────────────────

        $class7A = SchoolClass::create(['name' => 'Grade 7-A']);
        $class8B = SchoolClass::create(['name' => 'Grade 8-B']);

        // ── 3. Subjects ───────────────────────────────────────────────────────

        $math    = Subject::create(['name' => 'Mathematics']);
        $science = Subject::create(['name' => 'Science']);
        $english = Subject::create(['name' => 'English']);

        // ── 4. Enroll students into their homeroom class ──────────────────────

        Enrollment::create(['user_id' => $studentMaria->id, 'school_class_id' => $class7A->id]);
        Enrollment::create(['user_id' => $studentJuan->id,  'school_class_id' => $class7A->id]);
        Enrollment::create(['user_id' => $studentAna->id,   'school_class_id' => $class8B->id]);

        // ── 5. Assign teachers to subjects per class ──────────────────────────

        // Mr. Santos teaches Math and Science to Grade 7-A
        $cs7AMath = ClassSubject::create([
            'school_class_id' => $class7A->id,
            'subject_id'      => $math->id,
            'teacher_id'      => $teacherSantos->id,
        ]);

        $cs7AScience = ClassSubject::create([
            'school_class_id' => $class7A->id,
            'subject_id'      => $science->id,
            'teacher_id'      => $teacherSantos->id,
        ]);

        // Ms. Reyes teaches English to both classes
        $cs7AEnglish = ClassSubject::create([
            'school_class_id' => $class7A->id,
            'subject_id'      => $english->id,
            'teacher_id'      => $teacherReyes->id,
        ]);

        $cs8BEnglish = ClassSubject::create([
            'school_class_id' => $class8B->id,
            'subject_id'      => $english->id,
            'teacher_id'      => $teacherReyes->id,
        ]);

        // ── 6. Sample attendance records (past 7 school days) ─────────────────

        $students7A = [$studentMaria, $studentJuan];
        $sessions7A = [$cs7AMath, $cs7AScience, $cs7AEnglish];

        // Generate attendance for the past 7 days
        for ($daysAgo = 7; $daysAgo >= 1; $daysAgo--) {
            $date = now()->subDays($daysAgo)->format('Y-m-d');

            // Grade 7-A students (Math, Science, English)
            foreach ($sessions7A as $session) {
                foreach ($students7A as $student) {
                    // Mostly present, occasionally absent or late
                    $status = match(rand(1, 10)) {
                        1       => 'absent',
                        2       => 'late',
                        default => 'present',
                    };

                    AttendanceRecord::create([
                        'student_id'       => $student->id,
                        'class_subject_id' => $session->id,
                        'date'             => $date,
                        'status'           => $status,
                        'marked_by'        => $session->teacher_id,
                    ]);
                }
            }

            // Grade 8-B — Ana (English only)
            $status = rand(1, 8) === 1 ? 'absent' : 'present';
            AttendanceRecord::create([
                'student_id'       => $studentAna->id,
                'class_subject_id' => $cs8BEnglish->id,
                'date'             => $date,
                'status'           => $status,
                'marked_by'        => $teacherReyes->id,
            ]);
        }
    }
}
