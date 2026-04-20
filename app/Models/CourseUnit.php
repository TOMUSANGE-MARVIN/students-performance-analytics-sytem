<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseUnit extends Model
{
    protected $fillable = [
        'department_id', 'course_id', 'lecturer_id',
        'name', 'code', 'semester', 'year', 'credit_units', 'academic_year',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function courseworks()
    {
        return $this->hasMany(Coursework::class);
    }

    public function marks()
    {
        return $this->hasMany(CourseUnitMark::class);
    }
}
