<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'department_id', 'student_id',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ── Admin permissions (existing) ──
    public function permissions()
    {
        return $this->hasMany(AdminPermission::class, 'user_id');
    }

    // ── HOD / Lecturer: department ──
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // ── Student account: linked student record ──
    public function studentRecord()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // ── Lecturer: course units assigned ──
    public function courseUnits()
    {
        return $this->hasMany(CourseUnit::class, 'lecturer_id');
    }

    // ── Lecturer: courseworks created ──
    public function courseworks()
    {
        return $this->hasMany(Coursework::class, 'lecturer_id');
    }

    // ── Supervisor for projects ──
    public function supervisedProjects()
    {
        return $this->hasMany(Project::class, 'supervisor_id');
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ── Helpers ──
    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function isHod(): bool
    {
        return $this->role === 'hod';
    }

    public function isLecturer(): bool
    {
        return $this->role === 'lecturer';
    }

    public function isStudent(): bool
    {
        return $this->role === 'student';
    }
}
