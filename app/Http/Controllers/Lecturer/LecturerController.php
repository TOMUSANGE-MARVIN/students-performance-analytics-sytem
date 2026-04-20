<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\CourseUnit;
use App\Models\CourseUnitMark;
use App\Models\StudentSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LecturerController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $unitIds = CourseUnit::where('lecturer_id', $user->id)->pluck('id');

        $totalUnits = $unitIds->count();
        $totalStudents = CourseUnitMark::whereIn('course_unit_id', $unitIds)->distinct('student_id')->count('student_id');
        $totalSubmissions = StudentSubmission::whereHas('coursework', fn($q) => $q->whereIn('course_unit_id', $unitIds))->count();
        $pendingMark = StudentSubmission::whereHas('coursework', fn($q) => $q->whereIn('course_unit_id', $unitIds))
            ->where('status', 'submitted')->count();

        // Avg marks per course unit (for bar chart)
        $unitPerformance = CourseUnit::where('lecturer_id', $user->id)
            ->with('course')
            ->get()
            ->map(function ($unit) {
                $avg = CourseUnitMark::where('course_unit_id', $unit->id)->avg('total_marks');
                return [
                    'label' => $unit->code,
                    'name'  => $unit->name,
                    'avg'   => round($avg ?? 0, 1),
                    'count' => CourseUnitMark::where('course_unit_id', $unit->id)->count(),
                ];
            });

        // Recent submissions needing marking
        $recentSubmissions = StudentSubmission::whereHas('coursework', fn($q) => $q->whereIn('course_unit_id', $unitIds))
            ->where('status', 'submitted')
            ->with(['student', 'coursework.courseUnit'])
            ->latest('submitted_at')
            ->limit(10)
            ->get();

        return view('lecturer.dashboard', compact(
            'totalUnits', 'totalStudents', 'totalSubmissions', 'pendingMark',
            'unitPerformance', 'recentSubmissions'
        ));
    }

    public function students(Request $request)
    {
        $user = auth()->user();
        $unitIds = CourseUnit::where('lecturer_id', $user->id)->pluck('id');

        $studentIds = CourseUnitMark::whereIn('course_unit_id', $unitIds)
            ->distinct('student_id')
            ->pluck('student_id');

        $query = Student::whereIn('id', $studentIds)->with(['course', 'summary']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('enrollment_no', 'like', "%{$request->search}%");
            });
        }

        $students = $query->orderBy('name')->paginate(20);

        return view('lecturer.students', compact('students'));
    }
}
