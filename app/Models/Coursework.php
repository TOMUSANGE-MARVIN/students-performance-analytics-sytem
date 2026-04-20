<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coursework extends Model
{
    protected $fillable = [
        'course_unit_id', 'lecturer_id', 'title', 'description',
        'due_date', 'max_marks', 'type', 'file_path',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function courseUnit()
    {
        return $this->belongsTo(CourseUnit::class);
    }

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id');
    }

    public function submissions()
    {
        return $this->hasMany(StudentSubmission::class);
    }
}
