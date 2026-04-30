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
        Schema::create('student_free_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->nullable()->constrained('courses')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('course_chapter_id')->nullable()->constrained('course_chapters')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('chapter_exam_id')->nullable()->constrained('chapter_exams')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('exam_id')->nullable()->constrained('exams')->cascadeOnUpdate()->cascadeOnDelete();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('institute')->nullable();
            $table->integer('total_mark')->nullable();
            $table->integer('get_mark')->nullable();
            $table->integer('wrong_ans')->nullable();
            $table->integer('right_ans')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->dateTime('end_at')->nullable();
            $table->integer('exam_given_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_free_exams');
    }
};
