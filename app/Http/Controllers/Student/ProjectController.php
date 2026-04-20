<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private function getStudent(): ?Student
    {
        $studentId = auth()->user()->student_id;
        return $studentId ? Student::find($studentId) : null;
    }

    public function index()
    {
        $student = $this->getStudent();

        if (!$student) {
            return view('student.no-record');
        }

        $projects = Project::where('student_id', $student->id)
            ->with('supervisor')
            ->orderByDesc('created_at')
            ->get();

        // Available supervisors (lecturers & HODs in same department)
        $supervisors = User::whereIn('role', ['lecturer', 'hod'])
            ->where('department_id', $student->department_id)
            ->get();

        return view('student.projects', compact('student', 'projects', 'supervisors'));
    }

    public function store(Request $request)
    {
        $student = $this->getStudent();

        if (!$student) {
            abort(403);
        }

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'type'          => 'required|in:final_year,research,coursework',
            'supervisor_id' => 'nullable|exists:users,id',
            'description'   => 'nullable|string',
            'academic_year' => 'nullable|string|max:20',
        ]);

        Project::create(array_merge($validated, [
            'student_id' => $student->id,
            'status'     => 'proposed',
        ]));

        return back()->with('success', 'Project submitted for approval.');
    }
}
