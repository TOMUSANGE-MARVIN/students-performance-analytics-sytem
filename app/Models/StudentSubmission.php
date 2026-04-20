<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSubmission extends Model
{
    protected $fillable = [
        'coursework_id', 'student_id', 'submission_text', 'file_path',
        'submitted_at', 'marks_awarded', 'feedback', 'marked_by', 'status',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function coursework()
    {
        return $this->belongsTo(Coursework::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function markedBy()
    {
        return $this->belongsTo(User::class, 'marked_by');
    }
}
