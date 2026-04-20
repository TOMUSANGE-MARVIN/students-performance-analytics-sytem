<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['department_id', 'name', 'code', 'course_type', 'duration_years'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get total semesters for this course (duration_years * 2).
     */
    public function getTotalSemestersAttribute(): int
    {
        return $this->duration_years * 2;
    }

    /**
     * Get all year:semester pairs for this course.
     */
    public function getYearSemesterPairsAttribute(): array
    {
        $pairs = [];
        for ($year = 1; $year <= $this->duration_years; $year++) {
            $pairs[] = "{$year}:1";
            $pairs[] = "{$year}:2";
        }
        return $pairs;
    }
}
