<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Department;
use App\Models\Course;
use App\Models\StudentResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $departments = Department::orderBy('name')->get();
        $courses = collect();
        $students = collect();

        // Load courses if department selected
        if ($request->filled('department_id')) {
            $courses = Course::where('department_id', $request->department_id)->orderBy('name')->get();
        }

        // Load students if course selected
        if ($request->filled('course_id')) {
            $students = Student::where('course_id', $request->course_id)
                ->orderBy('name')
                ->get(['id', 'name', 'enrollment_no']);
        }

        return view('admin.analytics', compact('departments', 'courses', 'students'));
    }

    /**
     * API: Get performance data based on filters
     */
    public function getData(Request $request)
    {
        $departmentId = $request->input('department_id');
        $courseId = $request->input('course_id');
        $studentId = $request->input('student_id');
        $searchTerm = $request->input('search');

        // If searching for a specific student
        if ($searchTerm) {
            $student = Student::with(['results', 'course', 'departmentModel'])
                ->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', "%{$searchTerm}%")
                      ->orWhere('enrollment_no', 'like', "%{$searchTerm}%");
                })
                ->first();

            if ($student) {
                return response()->json([
                    'type' => 'student',
                    'student' => [
                        'id' => $student->id,
                        'name' => $student->name,
                        'enrollment_no' => $student->enrollment_no,
                        'department' => $student->departmentModel?->name ?? 'N/A',
                        'course' => $student->course?->name ?? 'N/A',
                        'course_duration' => $student->course?->duration_years ?? 4,
                    ],
                    'results' => $student->results->sortBy('semester')->map(fn($r) => [
                        'semester' => $r->semester,
                        'sgpa' => $r->sgpa,
                    ])->values(),
                    'summary' => $this->getStudentSummary($student),
                ]);
            }

            return response()->json(['type' => 'not_found', 'message' => 'Student not found']);
        }

        // Individual student selected
        if ($studentId) {
            $student = Student::with(['results', 'course', 'departmentModel'])->find($studentId);
            
            if ($student) {
                return response()->json([
                    'type' => 'student',
                    'student' => [
                        'id' => $student->id,
                        'name' => $student->name,
                        'enrollment_no' => $student->enrollment_no,
                        'department' => $student->departmentModel?->name ?? 'N/A',
                        'course' => $student->course?->name ?? 'N/A',
                        'course_duration' => $student->course?->duration_years ?? 4,
                    ],
                    'results' => $student->results->sortBy('semester')->map(fn($r) => [
                        'semester' => $r->semester,
                        'sgpa' => $r->sgpa,
                    ])->values(),
                    'summary' => $this->getStudentSummary($student),
                ]);
            }
        }

        // Course level analytics
        if ($courseId) {
            $course = Course::with('department')->find($courseId);
            $totalSemesters = $course ? $course->duration_years * 2 : 8;
            
            $avgBySemester = StudentResult::whereHas('student', fn($q) => $q->where('course_id', $courseId))
                ->whereNotNull('sgpa')
                ->where('sgpa', '>', 0)
                ->select('semester', DB::raw('AVG(sgpa) as avg_sgpa'), DB::raw('COUNT(*) as count'))
                ->groupBy('semester')
                ->orderBy('semester')
                ->get();

            $studentCount = Student::where('course_id', $courseId)->count();
            $distribution = $this->getGradeDistribution($courseId, 'course');

            return response()->json([
                'type' => 'course',
                'course' => [
                    'id' => $course->id,
                    'name' => $course->name,
                    'code' => $course->code,
                    'department' => $course->department?->name ?? 'N/A',
                    'duration_years' => $course->duration_years,
                    'total_semesters' => $totalSemesters,
                ],
                'student_count' => $studentCount,
                'semester_averages' => $avgBySemester,
                'distribution' => $distribution,
                'top_performers' => $this->getTopPerformers($courseId, 'course'),
            ]);
        }

        // Department level analytics
        if ($departmentId) {
            $department = Department::find($departmentId);
            $courseIds = Course::where('department_id', $departmentId)->pluck('id');
            
            $avgBySemester = StudentResult::whereHas('student', fn($q) => $q->whereIn('course_id', $courseIds))
                ->whereNotNull('sgpa')
                ->where('sgpa', '>', 0)
                ->select('semester', DB::raw('AVG(sgpa) as avg_sgpa'), DB::raw('COUNT(*) as count'))
                ->groupBy('semester')
                ->orderBy('semester')
                ->get();

            $studentCount = Student::whereIn('course_id', $courseIds)->count();
            $coursesCount = $courseIds->count();
            $distribution = $this->getGradeDistribution($departmentId, 'department');

            // Course-wise comparison
            $courseComparison = Course::where('department_id', $departmentId)
                ->withCount('students')
                ->get()
                ->map(function ($course) {
                    $avgGpa = StudentResult::whereHas('student', fn($q) => $q->where('course_id', $course->id))
                        ->whereNotNull('sgpa')
                        ->where('sgpa', '>', 0)
                        ->avg('sgpa');
                    return [
                        'id' => $course->id,
                        'name' => $course->name,
                        'code' => $course->code,
                        'students_count' => $course->students_count,
                        'avg_gpa' => round($avgGpa ?? 0, 2),
                    ];
                });

            return response()->json([
                'type' => 'department',
                'department' => [
                    'id' => $department->id,
                    'name' => $department->name,
                    'code' => $department->code,
                ],
                'student_count' => $studentCount,
                'courses_count' => $coursesCount,
                'semester_averages' => $avgBySemester,
                'distribution' => $distribution,
                'course_comparison' => $courseComparison,
                'top_performers' => $this->getTopPerformers($departmentId, 'department'),
            ]);
        }

        // Overall university analytics
        $avgBySemester = StudentResult::whereNotNull('sgpa')
            ->where('sgpa', '>', 0)
            ->select('semester', DB::raw('AVG(sgpa) as avg_sgpa'), DB::raw('COUNT(*) as count'))
            ->groupBy('semester')
            ->orderBy('semester')
            ->get();

        $studentCount = Student::count();
        $departmentCount = Department::count();
        $courseCount = Course::count();
        $distribution = $this->getGradeDistribution(null, 'all');

        // Department-wise comparison
        $departmentComparison = Department::all()->map(function ($dept) {
            $courseIds = Course::where('department_id', $dept->id)->pluck('id');
            $studentsCount = Student::whereIn('course_id', $courseIds)->count();
            $avgGpa = StudentResult::whereHas('student', fn($q) => $q->whereIn('course_id', $courseIds))
                ->whereNotNull('sgpa')
                ->where('sgpa', '>', 0)
                ->avg('sgpa');
            return [
                'id' => $dept->id,
                'name' => $dept->name,
                'code' => $dept->code,
                'students_count' => $studentsCount,
                'avg_gpa' => round($avgGpa ?? 0, 2),
            ];
        });

        return response()->json([
            'type' => 'overall',
            'student_count' => $studentCount,
            'department_count' => $departmentCount,
            'course_count' => $courseCount,
            'semester_averages' => $avgBySemester,
            'distribution' => $distribution,
            'department_comparison' => $departmentComparison,
            'top_performers' => $this->getTopPerformers(null, 'all'),
        ]);
    }

    /**
     * API: Get courses for department (for cascading dropdown)
     */
    public function getCourses($departmentId)
    {
        $courses = Course::where('department_id', $departmentId)->orderBy('name')->get(['id', 'name', 'code']);
        return response()->json($courses);
    }

    /**
     * API: Get students for course (for cascading dropdown)
     */
    public function getStudents($courseId)
    {
        $students = Student::where('course_id', $courseId)
            ->orderBy('name')
            ->get(['id', 'name', 'enrollment_no']);
        return response()->json($students);
    }

    /**
     * API: Search students
     */
    public function searchStudents(Request $request)
    {
        $term = $request->input('q');
        
        $students = Student::with(['course', 'departmentModel'])
            ->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                  ->orWhere('enrollment_no', 'like', "%{$term}%");
            })
            ->limit(10)
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'enrollment_no' => $s->enrollment_no,
                'course' => $s->course?->code ?? 'N/A',
                'department' => $s->departmentModel?->code ?? 'N/A',
            ]);

        return response()->json($students);
    }

    private function getStudentSummary($student)
    {
        $results = $student->results->whereNotNull('sgpa')->where('sgpa', '>', 0);
        
        if ($results->isEmpty()) {
            return [
                'cgpa' => 0,
                'highest_sgpa' => 0,
                'lowest_sgpa' => 0,
                'trend' => 'neutral',
            ];
        }

        $sgpas = $results->pluck('sgpa')->toArray();
        $cgpa = round(array_sum($sgpas) / count($sgpas), 2);
        
        // Determine trend
        $trend = 'neutral';
        if (count($sgpas) >= 2) {
            $firstHalf = array_slice($sgpas, 0, ceil(count($sgpas) / 2));
            $secondHalf = array_slice($sgpas, ceil(count($sgpas) / 2));
            $firstAvg = array_sum($firstHalf) / count($firstHalf);
            $secondAvg = array_sum($secondHalf) / count($secondHalf);
            
            if ($secondAvg > $firstAvg + 0.1) $trend = 'improving';
            elseif ($secondAvg < $firstAvg - 0.1) $trend = 'declining';
        }

        return [
            'cgpa' => $cgpa,
            'highest_sgpa' => round(max($sgpas), 2),
            'lowest_sgpa' => round(min($sgpas), 2),
            'trend' => $trend,
        ];
    }

    private function getGradeDistribution($id, $level)
    {
        $query = StudentResult::whereNotNull('sgpa')->where('sgpa', '>', 0);

        if ($level === 'course') {
            $query->whereHas('student', fn($q) => $q->where('course_id', $id));
        } elseif ($level === 'department') {
            $courseIds = Course::where('department_id', $id)->pluck('id');
            $query->whereHas('student', fn($q) => $q->whereIn('course_id', $courseIds));
        }

        $results = $query->pluck('sgpa');

        return [
            'excellent' => $results->filter(fn($s) => $s >= 4.0)->count(),
            'good' => $results->filter(fn($s) => $s >= 3.0 && $s < 4.0)->count(),
            'average' => $results->filter(fn($s) => $s >= 2.0 && $s < 3.0)->count(),
            'below_average' => $results->filter(fn($s) => $s < 2.0)->count(),
        ];
    }

    private function getTopPerformers($id, $level, $limit = 5)
    {
        $query = Student::with(['results', 'course', 'departmentModel']);

        if ($level === 'course') {
            $query->where('course_id', $id);
        } elseif ($level === 'department') {
            $courseIds = Course::where('department_id', $id)->pluck('id');
            $query->whereIn('course_id', $courseIds);
        }

        return $query->get()
            ->map(function ($student) {
                $results = $student->results->whereNotNull('sgpa')->where('sgpa', '>', 0);
                $cgpa = $results->isEmpty() ? 0 : round($results->avg('sgpa'), 2);
                return [
                    'id' => $student->id,
                    'name' => $student->name,
                    'enrollment_no' => $student->enrollment_no,
                    'course' => $student->course?->code ?? 'N/A',
                    'cgpa' => $cgpa,
                ];
            })
            ->sortByDesc('cgpa')
            ->take($limit)
            ->values();
    }
}
