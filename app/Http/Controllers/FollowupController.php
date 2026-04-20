<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentFollowup;
use App\Models\Department;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\AdminPermission;

class FollowupController extends Controller
{
    // Show the main follow-up page with a list of students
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

        return view('admin.followups', compact(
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
            'selectedCourse'
        ));
    }

    // Return follow-up history for a student (AJAX)
    public function show(Student $student)
    {
        $followups = $student->followups()
            ->with(['createdByUser', 'updatedByUser']) // Eager-load related users
            ->orderBy('followup_date', 'desc')
            ->get()
            ->map(function ($f) {
                return [
                    'id' => $f->id,
                    'followup_date' => optional($f->followup_date)->format('d-m-Y'),
                    'remark' => $f->remark ?? '',
                    'created_at' => optional($f->created_at)->format('d-m-Y H:i'),
                    'created_by' => $f->createdByUser?->name ?? 'Unknown',
                    'updated_by' => $f->updatedByUser?->name ?? 'N/A',
                ];
            });

        return response()->json([
            'student' => [
                'id' => $student->id,
                'name' => $student->name,
                'enrollment_no' => $student->enrollment_no,
            ],
            'followups' => $followups,
        ]);
    }

    // Store a new follow-up
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'     => 'required|exists:students,id',
            'followup_date'  => 'required|date',
            'remark'         => 'nullable|string',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();

        $followup = StudentFollowup::create($validated);

        return response()->json([
            'message' => 'Follow-up added successfully.',
            'followup' => [
                'id' => $followup->id,
                'followup_date' => optional($followup->followup_date)->format('d-m-Y'),
                'remark' => $followup->remark,
                'created_at' => optional($followup->created_at)->format('d-m-Y H:i'),
            ],
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'followup_date' => 'required|date',
            'remark'        => 'nullable|string',
        ]);

        $followup = StudentFollowup::findOrFail($id);
        $validated['updated_by'] = auth()->id(); // Add this
        $followup->update($validated);

        return response()->json([
            'message' => 'Follow-up updated successfully.',
            'followup' => [
                'id' => $followup->id,
                'followup_date' => optional($followup->followup_date)->format('d-m-Y'),
                'remark' => $followup->remark,
                'created_at' => optional($followup->created_at)->format('d-m-Y H:i'),
            ],
        ]);
    }

    // Delete a follow-up
    public function destroy($id)
    {
        $followup = StudentFollowup::findOrFail($id);
        $followup->delete();

        return response()->json(['message' => 'Follow-up deleted successfully.']);
    }

    public function edit($id)
    {
        $followup = StudentFollowup::findOrFail($id);
        return view('admin.followups.edit', compact('followup'));
    }
}
