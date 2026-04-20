<?php

namespace App\Http\Controllers\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Coursework;
use App\Models\CourseUnit;
use App\Models\Student;
use App\Models\StudentSubmission;
use Illuminate\Http\Request;

class CourseworkController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $unitIds = CourseUnit::where('lecturer_id', $user->id)->pluck('id');

        $courseworks = Coursework::whereIn('course_unit_id', $unitIds)
            ->with('courseUnit')
            ->withCount('submissions')
            ->orderByDesc('due_date')
            ->get();

        $units = CourseUnit::where('lecturer_id', $user->id)->get();

        return view('lecturer.coursework', compact('courseworks', 'units'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_unit_id' => 'required|exists:course_units,id',
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'due_date'       => 'required|date',
            'max_marks'      => 'required|numeric|min:1|max:100',
            'type'           => 'required|in:coursework,assignment,quiz,exam',
        ]);

        $unit = CourseUnit::findOrFail($validated['course_unit_id']);
        if ($unit->lecturer_id !== auth()->id()) {
            abort(403);
        }

        Coursework::create(array_merge($validated, ['lecturer_id' => auth()->id()]));

        return back()->with('success', 'Coursework created successfully.');
    }

    public function update(Request $request, Coursework $coursework)
    {
        if ($coursework->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'description'=> 'nullable|string',
            'due_date'   => 'required|date',
            'max_marks'  => 'required|numeric|min:1|max:100',
        ]);

        $coursework->update($validated);
        return back()->with('success', 'Coursework updated.');
    }

    public function destroy(Coursework $coursework)
    {
        if ($coursework->lecturer_id !== auth()->id()) {
            abort(403);
        }
        $coursework->delete();
        return back()->with('success', 'Coursework deleted.');
    }

    public function submissions(Coursework $coursework)
    {
        if ($coursework->lecturer_id !== auth()->id()) {
            abort(403);
        }

        $submissions = StudentSubmission::where('coursework_id', $coursework->id)
            ->with('student')
            ->orderByDesc('submitted_at')
            ->get();

        // Students in the course who haven't submitted yet
        $courseStudentIds = Student::where('course_id', $coursework->courseUnit->course_id)
            ->where('current_semester', $coursework->courseUnit->semester)
            ->pluck('id');

        $submittedIds = $submissions->pluck('student_id');
        $notSubmitted = Student::whereIn('id', $courseStudentIds)
            ->whereNotIn('id', $submittedIds)
            ->get();

        return view('lecturer.submissions', compact('coursework', 'submissions', 'notSubmitted'));
    }

    public function awardMark(Request $request, StudentSubmission $submission)
    {
        $validated = $request->validate([
            'marks_awarded' => 'required|numeric|min:0',
            'feedback'      => 'nullable|string',
        ]);

        $submission->update([
            'marks_awarded' => $validated['marks_awarded'],
            'feedback'      => $validated['feedback'] ?? null,
            'marked_by'     => auth()->id(),
            'status'        => 'marked',
        ]);

        return back()->with('success', 'Marks awarded successfully.');
    }
}
