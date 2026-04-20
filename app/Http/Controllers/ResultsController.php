<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Department;
use App\Models\Course;
use App\Models\AdminPermission;
use App\Models\StudentSummary;

class ResultsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $departmentId = $request->input('department_id');
        $courseId = $request->input('course_id');
        $academicYear = $request->input('academic_year');
        $currentYear = $request->input('current_year');
        $currentSemester = $request->input('current_semester');

        $user = auth()->user();
        $isSuperAdmin = $user->role === 'super_admin';

        $query = Student::with(['results', 'summary', 'departmentModel', 'course']);

        if (!$isSuperAdmin) {
            $permissions = AdminPermission::where('user_id', auth()->id())->get();
            if ($permissions->isEmpty()) {
                $query->whereRaw('0 = 1');
            } else {
                $allowedDepartments = $permissions->pluck('department')->unique()->values()->toArray();
                $allowedSemesters = $permissions->pluck('semester')->unique()->values()->toArray();
                $allowedDivisions = $permissions->pluck('division')->unique()->values()->toArray();
                $query->where(function ($q) use ($allowedDepartments, $allowedSemesters, $allowedDivisions) {
                    $q->whereIn('department', $allowedDepartments)
                      ->whereIn('current_semester', $allowedSemesters)
                      ->whereIn('division', $allowedDivisions);
                });
            }
        }

        $query->when($search, fn($q) => $q->where(fn($sub) =>
            $sub->where('name', 'like', "%{$search}%")
                ->orWhere('enrollment_no', 'like', "%{$search}%")
        ))
        ->when($departmentId, fn($q) => $q->where('department_id', $departmentId))
        ->when($courseId, fn($q) => $q->where('course_id', $courseId))
        ->when($academicYear, fn($q) => $q->where('academic_year', $academicYear))
        ->when($currentYear, fn($q) => $q->where('current_year', $currentYear))
        ->when($currentSemester, fn($q) => $q->where('current_semester', $currentSemester));

        $students = $query->orderByDesc('id')->paginate(15)->appends($request->query());

        $departments = Department::orderBy('name')->get();
        $courses = $departmentId ? Course::where('department_id', $departmentId)->get() : collect();
        $academicYears = Student::select('academic_year')->whereNotNull('academic_year')->distinct()->orderByDesc('academic_year')->pluck('academic_year');
        $selectedCourse = $courseId ? Course::find($courseId) : null;
        $summaries = StudentSummary::whereIn('student_id', $students->pluck('id'))->get()->keyBy('student_id');

        return view('admin.results', compact(
            'students',
            'search',
            'departmentId',
            'courseId',
            'academicYear',
            'currentYear',
            'currentSemester',
            'departments',
            'courses',
            'academicYears',
            'selectedCourse',
            'summaries'
        ));
    }
}
