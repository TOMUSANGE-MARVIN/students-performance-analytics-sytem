<?php

namespace App\Http\Controllers;

use App\Models\AdminPermission;
use App\Models\Student;
use App\Models\StudentResult;
use App\Models\StudentSummary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'super_admin') {
            $totalStudents = Student::count();
            $studentQuery = Student::query();
        } else {
            $permissions = $user->permissions()->get(['division', 'department', 'semester']);

            if ($permissions->isEmpty()) {
                $totalStudents = 0;
                $studentQuery = Student::whereRaw('0 = 1');
            } else {
                $studentQuery = Student::where(function ($query) use ($permissions) {
                    foreach ($permissions as $permission) {
                        $query->orWhere(function ($subQuery) use ($permission) {
                            $subQuery->where('division', $permission->division)
                                     ->where('department', $permission->department)
                                     ->where('current_semester', $permission->semester);
                        });
                    }
                });
                $totalStudents = $studentQuery->count();
            }
        }

        // Students by department (pie chart)
        $studentsByDepartment = Student::select('department', DB::raw('count(*) as total'))
            ->groupBy('department')
            ->orderByDesc('total')
            ->get();

        // Students by semester (bar chart)
        $studentsBySemester = Student::select('current_semester', DB::raw('count(*) as total'))
            ->groupBy('current_semester')
            ->orderBy('current_semester')
            ->get();

        // Gender distribution (doughnut chart)
        $genderDistribution = Student::select('gender', DB::raw('count(*) as total'))
            ->groupBy('gender')
            ->get();

        // Average SGPA by semester (line chart)
        $sgpaBySemester = StudentResult::select('semester', DB::raw('ROUND(AVG(sgpa), 2) as avg_sgpa'))
            ->groupBy('semester')
            ->orderBy('semester')
            ->get();

        // CGPA distribution (histogram buckets)
        $cgpaDistribution = StudentSummary::select(
                DB::raw("CASE WHEN cgpa >= 9 THEN '9-10' WHEN cgpa >= 8 THEN '8-9' WHEN cgpa >= 7 THEN '7-8' WHEN cgpa >= 6 THEN '6-7' WHEN cgpa >= 5 THEN '5-6' ELSE 'Below 5' END as cgpa_range"),
                DB::raw('count(*) as total')
            )
            ->groupBy('cgpa_range')
            ->get();

        // Summary stats
        $totalAdmins = User::count();
        $avgCgpa = StudentSummary::avg('cgpa');

        return view('admin.dashboard', compact(
            'totalStudents',
            'studentsByDepartment', 'studentsBySemester', 'genderDistribution',
            'sgpaBySemester', 'cgpaDistribution',
            'totalAdmins', 'avgCgpa'
        ));
    }
}

