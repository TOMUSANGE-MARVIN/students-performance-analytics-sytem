<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courseworks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('course_unit_id');
            $table->unsignedBigInteger('lecturer_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('due_date');
            $table->decimal('max_marks', 5, 2)->default(100);
            $table->enum('type', ['coursework', 'assignment', 'quiz', 'exam'])->default('coursework');
            $table->string('file_path')->nullable();
            $table->timestamps();

            $table->foreign('course_unit_id')->references('id')->on('course_units')->cascadeOnDelete();
            $table->foreign('lecturer_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courseworks');
    }
};
