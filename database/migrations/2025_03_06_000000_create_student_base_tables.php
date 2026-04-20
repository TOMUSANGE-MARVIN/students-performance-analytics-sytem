<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('sr_no')->nullable();
            $table->string('enrollment_no', 50)->nullable();
            $table->integer('current_semester')->nullable();
            $table->string('division', 50)->nullable();
            $table->string('name', 100)->nullable();
            $table->date('dob')->nullable();
            $table->string('gender', 10)->nullable();
            $table->text('address')->nullable();
            $table->string('email', 100)->nullable();
            $table->string('department', 100)->nullable();
            $table->string('school', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('student_contacts', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('student_id')->nullable();
            $table->string('student_mobile', 15)->nullable();
            $table->string('father_mobile', 15)->nullable();

            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
        });

        Schema::create('student_results', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('student_id')->nullable();
            $table->integer('semester')->nullable();
            $table->decimal('sgpa', 3, 2)->nullable();

            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
        });

        Schema::create('student_summary', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->integer('student_id')->nullable();
            $table->decimal('cgpa', 3, 2)->nullable();

            $table->foreign('student_id')->references('id')->on('students')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_summary');
        Schema::dropIfExists('student_results');
        Schema::dropIfExists('student_contacts');
        Schema::dropIfExists('students');
    }
};
