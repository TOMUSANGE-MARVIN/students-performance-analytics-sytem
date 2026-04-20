<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'sr_no',
        'name',
        'enrollment_no',
        'dob',
        'gender',
        'address',
        'email',
        'department',
        'school',
        'current_semester',
        'division',
        'department_id',
        'course_id',
        'academic_year',
        'current_year',
    ];

    public function departmentModel()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the year:semester display string (e.g. "2:1").
     */
    public function getYearSemesterAttribute(): string
    {
        if ($this->current_year && $this->current_semester) {
            return $this->current_year . ':' . $this->current_semester;
        }
        return '-';
    }

    /**
     * Get the academic year display (e.g. "2024/2025").
     */
    public function getAcademicYearDisplayAttribute(): string
    {
        return $this->academic_year ?? '-';
    }

    public function contact()
    {
        return $this->hasOne(StudentContact::class);
    }

    public function results()
    {
        return $this->hasMany(StudentResult::class);
    }

    public function summary()
    {
        return $this->hasOne(StudentSummary::class);
    }

    public function userAccount()
    {
        return $this->hasOne(User::class, 'student_id');
    }
}
