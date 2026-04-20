<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $cols = ['cast', 'category', 'aadhar_no', 'uid_no', 'hsc_school_uni', 'hsc_city', 'abc_id'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('students', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('student_results', function (Blueprint $table) {
            if (Schema::hasColumn('student_results', 'backlog_count')) {
                $table->dropColumn('backlog_count');
            }
        });

        // Drop the student_attendance table entirely
        Schema::dropIfExists('student_attendance');
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('cast')->nullable();
            $table->string('category')->nullable();
            $table->string('aadhar_no')->nullable();
            $table->string('uid_no')->nullable();
            $table->string('hsc_school_uni')->nullable();
            $table->string('hsc_city')->nullable();
            $table->string('abc_id')->nullable();
        });

        Schema::table('student_results', function (Blueprint $table) {
            $table->integer('backlog_count')->nullable();
        });

        Schema::create('student_attendance', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->integer('semester');
            $table->decimal('attendance_percent', 5, 2)->nullable();
        });
    }
};
