<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Department;
use App\Models\Course;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\AdminPermission;
use ZipArchive;
use App\Models\StudentSummary;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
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

        $query = Student::with(['departmentModel', 'course']);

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

        return view('admin.report', compact(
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


    public function generate(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'sections' => 'required|array|min:1',
        ]);

        $fields = $request->sections; // rename for consistency

        $relations = ['departmentModel', 'course'];
        $relations = array_merge($relations, array_filter([
            in_array('contact', $fields) ? 'contact' : null,
            // followups and attendance removed
            in_array('results', $fields) ? 'results' : null,
            in_array('summary', $fields) ? 'summary' : null,
        ]));

        $student = Student::with($relations)->findOrFail($request->student_id);

        $pdf = PDF::loadView('admin.report_pdf', [
            'student' => $student,
            'fields' => $fields,
        ]);

        return $pdf->download("student_{$student->id}_report.pdf");
    }

    public function generateAllReports(Request $request)
    {
        $request->validate([
            'sections' => 'required|array|min:1',
        ]);

        $fields = $request->sections;

        // Determine relationships to load based on selected fields
        $relations = ['departmentModel', 'course'];
        $relations = array_merge($relations, array_filter([
            in_array('contact', $fields) ? 'contact' : null,
            // followups and attendance removed
            in_array('results', $fields) ? 'results' : null,
            in_array('summary', $fields) ? 'summary' : null,
        ]));

        $query = Student::with($relations);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('enrollment_no', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('academic_year')) {
            $query->where('academic_year', $request->academic_year);
        }

        if ($request->filled('current_year')) {
            $query->where('current_year', $request->current_year);
        }

        if ($request->filled('current_semester')) {
            $query->where('current_semester', $request->current_semester);
        }

        $students = $query->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'No students found for the selected filters.');
        }

        // Temp folder setup
        $tempFolder = 'reports_temp';
        $folderPath = storage_path("app/{$tempFolder}");
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $zipFileName = 'student_reports_' . now()->format('Ymd_His') . '.zip';
        $zipPath = storage_path("app/{$zipFileName}");

        try {
            // Generate PDFs
            foreach ($students as $student) {
                $pdf = Pdf::loadView('admin.report_pdf', [
                    'student' => $student,
                    'fields' => $fields,
                ]);
                $filename = 'Report_' . $student->enrollment_no . '.pdf';
                $pdf->save("{$folderPath}/{$filename}");
            }

            // Zip the folder
            $zip = new ZipArchive;
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
                foreach (glob("{$folderPath}/*.pdf") as $file) {
                    $zip->addFile($file, basename($file));
                }
                $zip->close();
            } else {
                throw new \Exception('Failed to create ZIP archive.');
            }

            return response()->download($zipPath)->deleteFileAfterSend(true);
        } finally {
            // Cleanup
            foreach (glob("{$folderPath}/*.pdf") as $file) {
                unlink($file);
            }
            if (is_dir($folderPath)) {
                rmdir($folderPath);
            }
        }
    }
}
