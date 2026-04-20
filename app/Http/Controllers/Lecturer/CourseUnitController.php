<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\CourseUnit;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseUnitController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $units = CourseUnit::where('lecturer_id', $user->id)
            ->with(['course', 'department'])
            ->orderBy('year')->orderBy('semester')
            ->get();

        $courses = Course::where('department_id', $user->department_id)->get();

        return view('lecturer.course-units', compact('units', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:200',
            'code'         => 'required|string|max:30|unique:course_units,code',
            'course_id'    => 'required|exists:courses,id',
            'semester'     => 'required|integer|min:1|max:12',
            'year'         => 'required|integer|min:1|max:6',
            'credit_units' => 'required|integer|min:1|max:10',
            'academic_year'=> 'nullable|string|max:20',
        ]);

        $user = auth()->user();

        CourseUnit::create(array_merge($validated, [
            'department_id' => $user->department_id,
            'lecturer_id'   => $user->id,
        ]));

        return back()->with('success', 'Course unit created successfully.');
    }

    public function update(Request $request, CourseUnit $courseUnit)
    {
        if ($courseUnit->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'name'         => 'required|string|max:200',
            'semester'     => 'required|integer|min:1|max:12',
            'year'         => 'required|integer|min:1|max:6',
            'credit_units' => 'required|integer|min:1|max:10',
            'academic_year'=> 'nullable|string|max:20',
        ]);

        $courseUnit->update($validated);

        return back()->with('success', 'Course unit updated.');
    }

    public function destroy(CourseUnit $courseUnit)
    {
        if ($courseUnit->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $courseUnit->delete();
        return back()->with('success', 'Course unit deleted.');
    }
}
