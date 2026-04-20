<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Coursework;
use App\Models\StudentSubmission;
use App\Models\Project;
use App\Models\CourseUnit;
use App\Models\StudentResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentPortalController extends Controller
{
    private function getStudent(): ?Student
    {
        $studentId = auth()->user()->student_id;
        return $studentId ? Student::with(['results', 'summary', 'course'])->find($studentId) : null;
    }

    public function dashboard()
    {
        $student = $this->getStudent();

        if (!$student) {
            return view('student.no-record');
        }

        // SGPA per semester for Bar/Line chart
        $results = $student->results->sortBy('semester')->values();

        $semesterLabels = $results->map(fn($r) => 'Sem ' . $r->semester)->toArray();
        $sgpaData = $results->map(fn($r) => (float)$r->sgpa)->toArray();

        // Grade distribution for Pie chart
        $gradeDistribution = $results->countBy(function ($r) {
            $sgpa = (float)$r->sgpa;
            if ($sgpa >= 4.5) return 'Distinction (4.5+)';
            if ($sgpa >= 3.5) return 'Credit (3.5-4.4)';
            if ($sgpa >= 2.8) return 'Merit (2.8-3.4)';
            if ($sgpa >= 2.0) return 'Pass (2.0-2.7)';
            return 'Fail (<2.0)';
        });

        // KPIs
        $cgpa = $student->summary?->cgpa ?? 0;

        // Pending submissions
        $pendingSubmissions = 0;
        if ($student->course_id && $student->current_semester) {
            $unitIds = CourseUnit::where('course_id', $student->course_id)
                ->where('semester', $student->current_semester)
                ->pluck('id');

            $pendingSubmissions = Coursework::whereIn('course_unit_id', $unitIds)
                ->whereDoesntHave('submissions', fn($q) => $q->where('student_id', $student->id))
                ->where('due_date', '>=', now())
                ->count();
        }

        return view('student.dashboard', compact(
            'student', 'cgpa', 'pendingSubmissions',
            'semesterLabels', 'sgpaData', 'gradeDistribution'
        ));
    }

    public function coursework()
    {
        $student = $this->getStudent();

        if (!$student) {
            return view('student.no-record');
        }

        $unitIds = CourseUnit::where('course_id', $student->course_id)->pluck('id');

        $courseworks = Coursework::whereIn('course_unit_id', $unitIds)
            ->with(['courseUnit', 'lecturer'])
            ->orderByDesc('due_date')
            ->get()
            ->map(function ($cw) use ($student) {
                $cw->my_submission = StudentSubmission::where('coursework_id', $cw->id)
                    ->where('student_id', $student->id)
                    ->first();
                return $cw;
            });

        return view('student.coursework', compact('student', 'courseworks'));
    }

    public function performance()
    {
        $student = $this->getStudent();
        if (!$student) {
            return view('student.no-record');
        }

        $results = $student->results->whereNotNull('sgpa')->sortBy('semester')->values();

        $runningTotal = 0;
        $performanceRows = $results->map(function ($result, $index) use (&$runningTotal) {
            $sgpa = (float) $result->sgpa;
            $runningTotal += $sgpa;

            return [
                'semester' => (int) $result->semester,
                'sgpa' => $sgpa,
                'cgpa' => round($runningTotal / ($index + 1), 2),
            ];
        });

        $semesterLabels = $performanceRows->pluck('semester')->map(fn($sem) => 'Sem ' . $sem)->values();
        $sgpaSeries = $performanceRows->pluck('sgpa')->values();
        $cgpaSeries = $performanceRows->pluck('cgpa')->values();

        return view('student.performance', compact(
            'student',
            'performanceRows',
            'semesterLabels',
            'sgpaSeries',
            'cgpaSeries'
        ));
    }

    public function profile()
    {
        $studentId = auth()->user()->student_id;
        $student = $studentId
            ? Student::with(['contact', 'summary', 'course.department', 'results'])->find($studentId)
            : null;

        if (!$student) {
            return view('student.no-record');
        }

        $completedResults = $student->results->whereNotNull('sgpa')->sortBy('semester')->values();
        $bestSemester = $completedResults->sortByDesc('sgpa')->first();
        $worstSemester = $completedResults->sortBy('sgpa')->first();

        return view('student.profile', compact('student', 'completedResults', 'bestSemester', 'worstSemester'));
    }

    public function submit(Request $request, Coursework $coursework)
    {
        $student = $this->getStudent();

        if (!$student) {
            abort(403);
        }

        $validated = $request->validate([
            'submission_text' => 'nullable|string',
        ]);

        $existing = StudentSubmission::where('coursework_id', $coursework->id)
            ->where('student_id', $student->id)
            ->first();

        $isLate = now()->gt($coursework->due_date);
        $status = $isLate ? 'late' : 'submitted';

        if ($existing) {
            $existing->update([
                'submission_text' => $validated['submission_text'],
                'submitted_at'    => now(),
                'status'          => $status,
            ]);
        } else {
            StudentSubmission::create([
                'coursework_id'   => $coursework->id,
                'student_id'      => $student->id,
                'submission_text' => $validated['submission_text'],
                'submitted_at'    => now(),
                'status'          => $status,
            ]);
        }

        return back()->with('success', 'Submission recorded successfully.');
    }
}
