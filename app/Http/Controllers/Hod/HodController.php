<?php

namespace App\Http\Controllers\Hod;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Course;
use App\Models\CourseUnit;
use App\Models\CourseUnitMark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetNotification;

class HodController extends Controller
{
    private function getDepartment()
    {
        return auth()->user()->department;
    }

    public function dashboard(Request $request)
    {
        $dept = $this->getDepartment();
        if (!$dept) {
            abort(403, 'No department is assigned to this HOD account.');
        }

        $courses = Course::where('department_id', $dept->id)
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'duration_years']);

        $selectedCourseId = $request->filled('course_id') ? (int) $request->input('course_id') : null;
        $selectedCourse = $selectedCourseId ? $courses->firstWhere('id', $selectedCourseId) : null;
        if ($selectedCourseId && !$selectedCourse) {
            abort(403, 'Selected course is not in your department.');
        }

        // Lecturers in this department (or in selected course if filtered)
        $lecturerBase = User::where('role', 'lecturer')
            ->where('department_id', $dept?->id)
            ->get();

        // Students and course units scoped by selected course if provided
        $totalStudents = Student::where('department_id', $dept->id)
            ->when($selectedCourseId, fn($q) => $q->where('course_id', $selectedCourseId))
            ->count();

        $totalCourseUnits = CourseUnit::where('department_id', $dept->id)
            ->when($selectedCourseId, fn($q) => $q->where('course_id', $selectedCourseId))
            ->count();

        // Average marks per lecturer, constrained to selected course when active
        $lecturerPerformance = $lecturerBase
            ->map(function ($lec) use ($dept, $selectedCourseId) {
                $unitIds = CourseUnit::where('department_id', $dept->id)
                    ->where('lecturer_id', $lec->id)
                    ->when($selectedCourseId, fn($q) => $q->where('course_id', $selectedCourseId))
                    ->pluck('id');

                $avg = CourseUnitMark::whereIn('course_unit_id',
                    $unitIds
                )->avg('total_marks');

                $studentCount = CourseUnitMark::whereIn('course_unit_id', $unitIds)
                    ->distinct('student_id')
                    ->count('student_id');

                return [
                    'name' => $lec->name,
                    'avg_marks' => round($avg ?? 0, 1),
                    'units' => $unitIds->count(),
                    'students' => $studentCount,
                ];
            })
            ->when($selectedCourseId, fn($collection) => $collection->where('units', '>', 0))
            ->values();

        $totalLecturers = $selectedCourseId
            ? $lecturerPerformance->count()
            : $lecturerBase->count();

        // SGPA trend by semester
        $semesterPerformance = DB::table('student_results')
            ->join('students', 'students.id', '=', 'student_results.student_id')
            ->where('students.department_id', $dept->id)
            ->when($selectedCourseId, fn($q) => $q->where('students.course_id', $selectedCourseId))
            ->whereNotNull('student_results.sgpa')
            ->select(
                'student_results.semester',
                DB::raw('AVG(student_results.sgpa) as avg_sgpa'),
                DB::raw('COUNT(DISTINCT students.id) as student_count')
            )
            ->groupBy('student_results.semester')
            ->orderBy('student_results.semester')
            ->get();

        // CGPA distribution in department
        $cgpaRanges = DB::table('student_summary')
            ->join('students', 'students.id', '=', 'student_summary.student_id')
            ->where('students.department_id', $dept->id)
            ->when($selectedCourseId, fn($q) => $q->where('students.course_id', $selectedCourseId))
            ->whereNotNull('student_summary.cgpa')
            ->selectRaw("
                CASE
                    WHEN cgpa >= 4.5 THEN 'First Class (4.5+)'
                    WHEN cgpa >= 3.5 THEN 'Second Upper (3.5-4.4)'
                    WHEN cgpa >= 2.8 THEN 'Second Lower (2.8-3.4)'
                    WHEN cgpa >= 2.0 THEN 'Pass (2.0-2.7)'
                    ELSE 'Fail (<2.0)'
                END as grade_class,
                COUNT(*) as total
            ")
            ->groupBy('grade_class')
            ->get();

        return view('hod.dashboard', compact(
            'dept',
            'courses',
            'selectedCourse',
            'selectedCourseId',
            'totalStudents',
            'totalLecturers',
            'totalCourseUnits',
            'lecturerPerformance',
            'semesterPerformance',
            'cgpaRanges'
        ));
    }

    public function lecturers()
    {
        $dept = $this->getDepartment();

        $lecturers = User::where('role', 'lecturer')
            ->where('department_id', $dept?->id)
            ->with('courseUnits.course')
            ->get()
            ->map(function ($lec) {
                $unitIds = $lec->courseUnits->pluck('id');
                $avgMarks = CourseUnitMark::whereIn('course_unit_id', $unitIds)->avg('total_marks');
                $totalStudents = CourseUnitMark::whereIn('course_unit_id', $unitIds)->distinct('student_id')->count('student_id');
                $lec->avg_marks = round($avgMarks ?? 0, 1);
                $lec->total_students = $totalStudents;
                return $lec;
            });

        return view('hod.lecturers', compact('dept', 'lecturers'));
    }

    public function students(Request $request)
    {
        $dept = $this->getDepartment();
        if (!$dept) {
            abort(403, 'No department is assigned to this HOD account.');
        }

        $query = Student::where('department_id', $dept?->id)
            ->with(['course', 'summary', 'results']);

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('enrollment_no', 'like', "%{$request->search}%");
            });
        }

        $students = $query->orderBy('name')->paginate(20);

        $academicYears = Student::where('department_id', $dept?->id)
            ->whereNotNull('academic_year')
            ->distinct()
            ->pluck('academic_year')
            ->sort()
            ->values();

        return view('hod.students', compact('dept', 'students', 'academicYears'));
    }

    public function studentPerformance(Student $student)
    {
        $dept = $this->getDepartment();
        if (!$dept || $student->department_id !== $dept->id) {
            abort(403, 'You are not authorized to view this student.');
        }

        $student->load(['course.department', 'summary', 'results']);
        $results = $student->results->sortBy('semester')->values();
        $completed = $results->whereNotNull('sgpa')->values();

        $semesterLabels = $completed->map(fn($r) => 'Sem ' . $r->semester)->values();
        $sgpaData = $completed->map(fn($r) => (float) $r->sgpa)->values();
        $cgpa = $student->summary?->cgpa ?? ($completed->isNotEmpty() ? round($completed->avg('sgpa'), 2) : 0);
        $highest = $completed->max('sgpa') ?? 0;
        $lowest = $completed->min('sgpa') ?? 0;

        return view('hod.student-performance', compact(
            'student',
            'semesterLabels',
            'sgpaData',
            'cgpa',
            'highest',
            'lowest',
            'completed'
        ));
    }

    public function showResetForm()
    {
        return view('hod.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        Mail::to($user->email)->send(
            new PasswordResetNotification($user->name, $user->email, $request->new_password_confirmation)
        );

        return back()->with('success', 'Password updated successfully');
    }
}
