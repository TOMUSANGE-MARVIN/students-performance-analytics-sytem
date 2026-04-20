<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseUnitMark extends Model
{
    protected $fillable = [
        'course_unit_id', 'student_id', 'coursework_marks', 'exam_marks',
        'total_marks', 'max_marks', 'awarded_by', 'remarks',
    ];

    public function courseUnit()
    {
        return $this->belongsTo(CourseUnit::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function awardedBy()
    {
        return $this->belongsTo(User::class, 'awarded_by');
    }
}
