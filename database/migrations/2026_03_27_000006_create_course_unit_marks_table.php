<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_unit_marks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_unit_id');
            $table->integer('student_id');
            $table->decimal('coursework_marks', 5, 2)->nullable();
            $table->decimal('exam_marks', 5, 2)->nullable();
            $table->decimal('total_marks', 5, 2)->nullable();
            $table->decimal('max_marks', 5, 2)->default(100);
            $table->unsignedBigInteger('awarded_by');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->foreign('course_unit_id')->references('id')->on('course_units')->cascadeOnDelete();
            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
            $table->foreign('awarded_by')->references('id')->on('users')->cascadeOnDelete();

            $table->unique(['course_unit_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_unit_marks');
    }
};
