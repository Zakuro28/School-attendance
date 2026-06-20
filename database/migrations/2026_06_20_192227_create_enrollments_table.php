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
        // enrollments: links a student (user) to their homeroom class.
        // A student belongs to exactly one class at a time.
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')          // the student
                  ->constrained()
                  ->cascadeOnDelete();             // deleting a user removes their enrollment
            $table->foreignId('school_class_id')
                  ->constrained()
                  ->cascadeOnDelete();
            $table->timestamps();

            // Each student can only appear once in this table
            $table->unique('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
