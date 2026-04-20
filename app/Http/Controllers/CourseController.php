<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Department;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('department');

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%');
            });
        }

        $courses = $query->orderBy('name')->paginate(20)->withQueryString();
        $departments = Department::orderBy('name')->get();

        return view('admin.courses', compact('courses', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'department_id'  => 'required|exists:departments,id',
            'name'           => 'required|string|max:200',
            'code'           => 'required|string|max:30|unique:courses,code',
            'course_type'    => 'nullable|string|max:50',
            'duration_years' => 'required|integer|min:1|max:6',
        ]);

        Course::create($request->only('department_id', 'name', 'code', 'course_type', 'duration_years'));

        return back()->with('success', 'Course created successfully.');
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'department_id'  => 'required|exists:departments,id',
            'name'           => 'required|string|max:200',
            'code'           => 'required|string|max:30|unique:courses,code,' . $course->id,
            'course_type'    => 'nullable|string|max:50',
            'duration_years' => 'required|integer|min:1|max:6',
        ]);

        $course->update($request->only('department_id', 'name', 'code', 'course_type', 'duration_years'));

        return back()->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course)
    {
        if ($course->students()->count() > 0) {
            return back()->with('error', 'Cannot delete course — it has enrolled students.');
        }

        $course->delete();

        return back()->with('success', 'Course deleted.');
    }
}
