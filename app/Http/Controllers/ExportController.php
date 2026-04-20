<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;

class ExportController extends Controller
{
    public function index()
    {
        return view('admin.export');
    }

    public function download()
    {
        if (Auth::user()->role !== 'super_admin') {
            abort(403, 'Unauthorized action.');
        }

        $students = Student::with(['departmentModel', 'course', 'contact', 'results'])->get();

        // Determine the max semesters across all students for dynamic columns
        $maxSemesters = $students->max(function ($s) {
            return $s->course ? $s->course->duration_years * 2 : 0;
        });
        $maxSemesters = max($maxSemesters, 8); // minimum 8 columns for safety

        $headers = [
            'sr_no', 'name', 'enrollment_no', 'department', 'course', 'academic_year',
            'current_year', 'current_semester', 'dob', 'email', 'gender', 'address',
            'student_mobile', 'father_mobile',
        ];
        for ($i = 1; $i <= $maxSemesters; $i++) { $headers[] = "result_$i"; }
        $headers[] = 'cgpa';

        $rows = [];
        foreach ($students as $student) {
            $results = $student->results->sortBy('semester')->pluck('sgpa')->pad($maxSemesters, '')->toArray();
            $cgpa = $student->results->whereNotNull('sgpa')->avg('sgpa');

            $rows[] = [
                $student->sr_no,
                $student->name,
                $student->enrollment_no,
                $student->departmentModel->name ?? '',
                $student->course->name ?? '',
                $student->academic_year ?? '',
                $student->current_year ?? '',
                $student->current_semester,
                $student->dob,
                $student->email,
                $student->gender,
                $student->address,
                $student->contact->student_mobile ?? '',
                $student->contact->father_mobile ?? '',
                ...$results,
                $cgpa ? round($cgpa, 2) : ''
            ];
        }

        $filename = "students_export_" . now()->format('Y_m_d_H_i') . ".csv";
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);
        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }
        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }
}
