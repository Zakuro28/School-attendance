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
        // class_subjects: links a subject to a class and assigns a teacher to it.
        // Example: "Mr. Santos teaches Mathematics to Grade 7-A"
        Schema::create('class_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('subject_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->foreignId('teacher_id')       // must be a user with role = 'teacher'
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->timestamps();

            // A subject can only be assigned once per class
            $table->unique(['school_class_id', 'subject_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_subjects');
    }
};
