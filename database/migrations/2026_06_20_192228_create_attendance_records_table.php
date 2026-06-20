<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // attendance_records: one row per student, per subject session, per date.
        // This is the core table — everything else exists to support it.
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->foreignId('class_subject_id') // which subject session this is for
                  ->constrained()
                  ->cascadeOnDelete();
            $table->date('date');                  // the calendar date of attendance
            $table->enum('status', ['present', 'absent', 'late']);
            $table->foreignId('marked_by')        // the teacher who submitted this record
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->timestamps();

            // Prevent a student being marked twice for the same session on the same day
            $table->unique(['student_id', 'class_subject_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
