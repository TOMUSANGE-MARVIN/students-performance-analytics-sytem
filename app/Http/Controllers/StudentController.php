<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentContact;
use App\Models\StudentResult;
use App\Models\StudentSummary;
use App\Models\Department;
use App\Models\Course;
use Illuminate\Support\Facades\DB;
use App\Models\AdminPermission;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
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

        $query = Student::with(['contact', 'results', 'summary', 'departmentModel', 'course']);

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
        $courses = $courseId ? Course::where('department_id', $departmentId)->get() : collect();
        $academicYears = Student::select('academic_year')->whereNotNull('academic_year')->distinct()->orderByDesc('academic_year')->pluck('academic_year');

        // For the selected course, determine max years
        $selectedCourse = $courseId ? Course::find($courseId) : null;

        return view('admin.students', compact(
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

    /**
     * API: Get courses for a department (for cascading dropdown).
     */
    public function getCourses($departmentId)
    {
        $courses = Course::where('department_id', $departmentId)->orderBy('name')->get(['id', 'name', 'code', 'course_type', 'duration_years']);
        return response()->json($courses);
    }

    private function resolveUniqueStudentLoginEmail(?string $preferredEmail, string $enrollmentNo): string
    {
        $preferredEmail = $preferredEmail ? strtolower(trim($preferredEmail)) : null;
        $baseEmail = filter_var($preferredEmail, FILTER_VALIDATE_EMAIL)
            ? $preferredEmail
            : strtolower(str_replace([' ', '/'], '', $enrollmentNo)) . '@students.kiu.ac.ug';

        $email = $baseEmail;
        $suffix = 1;
        while (User::where('email', $email)->exists()) {
            [$localPart, $domainPart] = explode('@', $baseEmail, 2);
            $email = "{$localPart}+{$suffix}@{$domainPart}";
            $suffix++;
        }

        return $email;
    }

    private function syncStudentUserAccount(Student $student, string $email, ?string $plainPassword = null): void
    {
        $normalizedEmail = strtolower(trim($email));
        $studentUser = User::where('student_id', $student->id)->first();

        $payload = [
            'name' => $student->name,
            'email' => $normalizedEmail,
            'role' => 'student',
            'department_id' => $student->department_id,
            'student_id' => $student->id,
        ];

        if (!empty($plainPassword)) {
            $payload['password'] = Hash::make($plainPassword);
        }

        if ($studentUser) {
            $studentUser->update($payload);
            return;
        }

        if (empty($payload['password'])) {
            $payload['password'] = Hash::make($student->enrollment_no);
        }

        User::create($payload);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'enrollment_no' => ['required', 'string', 'unique:students', 'regex:/^\d{4}-\d{2}-\d{5}$/'],
            'name' => 'required|string',
            'student_mobile' => 'nullable|string',
            'father_mobile' => 'nullable|string',
            'dob' => 'nullable|date',
            'address' => 'nullable|string',
            'email' => ['required', 'email', 'unique:students,email', 'unique:users,email'],
            'gender' => 'nullable|string',
            'department' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'course_id' => 'nullable|exists:courses,id',
            'academic_year' => 'nullable|string|max:20',
            'current_year' => 'nullable|integer|min:1|max:6',
            'school' => 'nullable|string',
            'current_semester' => 'nullable|integer',
            'division' => 'nullable|string',
            'login_password' => 'required|string|min:6|confirmed',
        ]);

        // Auto-fill department text from department_id if provided
        if (!empty($validated['department_id']) && empty($validated['department'])) {
            $dept = Department::find($validated['department_id']);
            if ($dept) {
                $validated['department'] = $dept->name;
            }
        }

        DB::transaction(function () use ($validated, $request) {
            $studentData = $validated;
            $studentData['email'] = strtolower(trim($studentData['email']));
            unset($studentData['login_password']);
            $studentData['sr_no'] = (Student::max('sr_no') ?? 0) + 1;

            $student = Student::create($studentData);

            StudentContact::create([
                'student_id' => $student->id,
                'student_mobile' => $request->student_mobile,
                'father_mobile' => $request->father_mobile,
            ]);

            // Determine total semesters from course or default 8
            $course = $request->course_id ? Course::find($request->course_id) : null;
            $totalSemesters = $course ? $course->duration_years * 2 : 8;

            for ($i = 1; $i <= $totalSemesters; $i++) {
                StudentResult::create([
                    'student_id' => $student->id,
                    'semester' => $i,
                    'sgpa' => $request->input("result_$i", null),
                ]);
            }

            StudentSummary::create([
                'student_id' => $student->id,
                'cgpa' => $request->input("cgpa", 0),
            ]);

            $this->syncStudentUserAccount($student, $studentData['email'], $request->input('login_password'));
        });

        return redirect()->route('admin.students')->with('success', 'Student added successfully. Login account created.');
    }


    public function edit($id)
    {
        $student = Student::with(['contact', 'results', 'summary', 'departmentModel', 'course', 'userAccount'])->findOrFail($id);
        return response()->json($student);
    }


    public function show($id)
    {
        $student = Student::with(['contact', 'followups', 'attendances', 'results', 'summary'])->findOrFail($id);
        return view('admin.students.show', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $studentUser = User::where('student_id', $student->id)->first();

        $validated = $request->validate([
            'enrollment_no' => ['required', 'string', 'unique:students,enrollment_no,' . $student->id, 'regex:/^\d{4}-\d{2}-\d{5}$/'],
            'name' => 'required|string',
            'student_mobile' => 'nullable|string',
            'father_mobile' => 'nullable|string',
            'dob' => 'nullable|date',
            'address' => 'nullable|string',
            'email' => [
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($student->id),
                Rule::unique('users', 'email')->ignore($studentUser?->id),
            ],
            'gender' => 'nullable|string',
            'department' => 'nullable|string',
            'department_id' => 'nullable|exists:departments,id',
            'course_id' => 'nullable|exists:courses,id',
            'academic_year' => 'nullable|string|max:20',
            'current_year' => 'nullable|integer|min:1|max:6',
            'school' => 'nullable|string',
            'current_semester' => 'nullable|integer',
            'division' => 'nullable|string|max:10',
            'login_password' => 'nullable|string|min:6|confirmed',
        ]);

        if (!empty($validated['department_id']) && empty($validated['department'])) {
            $dept = Department::find($validated['department_id']);
            if ($dept) {
                $validated['department'] = $dept->name;
            }
        }

        DB::transaction(function () use ($student, $validated, $request) {
            $studentData = $validated;
            $studentData['email'] = strtolower(trim($studentData['email']));
            unset($studentData['login_password']);
            $student->update($studentData);

            $student->contact()->updateOrCreate(
                ['student_id' => $student->id],
                ['student_mobile' => $request->student_mobile, 'father_mobile' => $request->father_mobile]
            );

            foreach ($student->results as $result) {
                $result->update([
                    'sgpa' => $request->input("result_{$result->semester}", null),
                ]);
            }

            $student->summary()->updateOrCreate(
                ['student_id' => $student->id],
                ['cgpa' => $request->input("cgpa", 0)]
            );

            $this->syncStudentUserAccount($student->fresh(), $studentData['email'], $request->input('login_password'));
        });

        return redirect()->route('admin.students')->with('success', 'Student updated successfully. Login account synced.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        DB::transaction(function () use ($student) {
            User::where('student_id', $student->id)->delete();
            $student->contact()->delete();
            $student->results()->delete();
            $student->summary()->delete();
            $student->delete();
        });

        return redirect()->route('admin.students')->with('success', 'Student deleted successfully.');
    }

    public function deleteAll()
    {
        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::transaction(function () {
                $studentIds = Student::pluck('id');

                DB::table('users')->whereIn('student_id', $studentIds)->delete();
                DB::table('student_contacts')->whereIn('student_id', $studentIds)->delete();
                DB::table('student_results')->whereIn('student_id', $studentIds)->delete();
                DB::table('student_summary')->whereIn('student_id', $studentIds)->delete();

                DB::table('students')->delete();
            });

            DB::statement('ALTER TABLE students AUTO_INCREMENT = 1');

            return redirect()->route('admin.students')->with('success', 'All students deleted!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete students: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        try {
            $request->validate([
                'csv_file' => 'required|file|mimes:csv,txt',
            ]);

            $file = $request->file('csv_file');
            $handle = fopen($file, 'r');
            $header = fgetcsv($handle); // First row (field names)
            $header = array_map(fn($h) => strtolower(trim($h)), $header);

            $importedCount = 0;
            $skippedCount = 0;
            $errors = [];

            while (($row = fgetcsv($handle)) !== false) {
                try {
                    $data = array_combine($header, $row);

                    // Check for duplicate enrollment_no or email
                    $existsQuery = Student::where('enrollment_no', $data['enrollment_no'] ?? null);
                    if (!empty($data['email'])) {
                        $existsQuery->orWhere('email', $data['email']);
                    }
                    $exists = $existsQuery->exists();

                    if ($exists) {
                        $skippedCount++;
                        continue;
                    }

                    // Generate next sr_no
                    $latestSrNo = Student::max('sr_no') ?? 0;
                    $data['sr_no'] = $latestSrNo + 1;
                    $loginEmail = $this->resolveUniqueStudentLoginEmail($data['email'] ?? null, $data['enrollment_no'] ?? ('student-' . $data['sr_no']));

                    // Insert student
                    $student = Student::create([
                        'sr_no' => $data['sr_no'],
                        'name' => $data['name'] ?? null,
                        'enrollment_no' => $data['enrollment_no'] ?? null,
                        'department' => $data['department'] ?? null,
                        'current_semester' => $data['current_semester'] ?? null,
                        'school' => $data['school'] ?? null,
                        'division' => $data['division'] ?? null,
                        'dob' => $data['dob'] ?? null,
                        'email' => $loginEmail,
                        'gender' => $data['gender'] ?? null,
                        'address' => $data['address'] ?? null,
                    ]);

                    $plainPassword = !empty($data['password']) ? (string) $data['password'] : (string) ($data['enrollment_no'] ?? 'student12345');
                    $this->syncStudentUserAccount($student, $loginEmail, $plainPassword);

                    // Insert Contact
                    $student->contact()->create([
                        'student_mobile' => $data['student_mobile'] ?? null,
                        'father_mobile' => $data['father_mobile'] ?? null,
                    ]);

                    $currentSemester = (int) ($data['current_semester'] ?? 1);

                    // Results (Semester 1–8)
                    for ($i = 1; $i <= 8; $i++) {
                        $sgpa = ($i < $currentSemester) ? ($data["result_$i"] ?? null) : null;

                        $student->results()->create([
                            'semester' => $i,
                            'sgpa' => $sgpa,
                        ]);
                    }
                
                    $student->summary()->create([
                        'student_id' => $student->id,
                        'cgpa' => isset($data['cgpa']) && $data['cgpa'] !== '' ? $data['cgpa'] : null,
                    ]);

                    $importedCount++;
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($importedCount + $skippedCount + 1) . ": " . $e->getMessage();
                    $skippedCount++;
                    continue;
                }
            }

            fclose($handle);

            if (count($errors)) {
                $errorMessage = "Imported $importedCount students, skipped $skippedCount records. Issues:\n" . implode("\n", array_slice($errors, 0, 5));
                if (count($errors) > 5) {
                    $errorMessage .= "\n...and " . (count($errors) - 5) . " more errors";
                }
                throw new \Exception($errorMessage);
            }

            return response()->json([
                'success' => true,
                'message' => "Successfully imported $importedCount students" . ($skippedCount ? " (skipped $skippedCount duplicates)" : ""),
                'imported' => $importedCount,
                'skipped' => $skippedCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'imported' => $importedCount ?? 0,
                'skipped' => $skippedCount ?? 0
            ], 422);
        }
    }
}
