<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('coursework_id');
            $table->integer('student_id');
            $table->text('submission_text')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('marks_awarded', 5, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->unsignedBigInteger('marked_by')->nullable();
            $table->enum('status', ['pending', 'submitted', 'marked', 'late'])->default('pending');
            $table->timestamps();

            $table->foreign('coursework_id')->references('id')->on('courseworks')->cascadeOnDelete();
            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
            $table->foreign('marked_by')->references('id')->on('users')->nullOnDelete();

            $table->unique(['coursework_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_submissions');
    }
};
