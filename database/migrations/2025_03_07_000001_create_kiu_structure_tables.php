<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Departments table
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('code', 20)->unique();
            $table->timestamps();
        });

        // Courses table
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained('departments')->cascadeOnDelete();
            $table->string('name', 200);
            $table->string('code', 30)->unique();
            $table->enum('course_type', ['bachelor', 'diploma'])->default('bachelor');
            $table->unsignedTinyInteger('duration_years')->default(3);
            $table->timestamps();
        });

        // Alter students table to add KIU fields
        Schema::table('students', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->nullable()->after('id');
            $table->unsignedBigInteger('course_id')->nullable()->after('department_id');
            $table->string('academic_year', 20)->nullable()->after('course_id');
            $table->unsignedTinyInteger('current_year')->nullable()->after('academic_year');

            $table->foreign('department_id')->references('id')->on('departments')->nullOnDelete();
            $table->foreign('course_id')->references('id')->on('courses')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['course_id']);
            $table->dropColumn(['department_id', 'course_id', 'academic_year', 'current_year']);
        });

        Schema::dropIfExists('courses');
        Schema::dropIfExists('departments');
    }
};
