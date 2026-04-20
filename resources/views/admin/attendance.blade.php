@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Attendance</h1>
    <p class="text-slate-400 text-sm mt-0.5">View semester-wise attendance percentages for students</p>
  </div>
</div>

<div class="flex items-start gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm">
  <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  <span><strong>Note:</strong> Attendance data is view-only here. To make changes, use the <a href="{{ route('admin.students') }}" class="underline font-semibold hover:text-emerald-800">Students</a> section.</span>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <form method="GET" action="{{ route('admin.attendance') }}" class="flex flex-wrap items-end gap-4">
    <div class="flex-1 min-w-[200px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Search</label>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Search by name or enrollment"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
    </div>

    <div class="min-w-[140px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Academic Year</label>
      <select name="academic_year" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Academic Years</option>
        @foreach($academicYears as $ay)
        <option value="{{ $ay }}" {{ request('academic_year') == $ay ? 'selected' : '' }}>{{ $ay }}</option>
        @endforeach
      </select>
    </div>

    <div class="min-w-[180px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department</label>
      <select name="department_id" id="filterDepartment" onchange="loadFilterCourses(this.value)"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Departments</option>
        @foreach($departments as $dept)
        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->code }} - {{ $dept->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="min-w-[180px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course</label>
      <select name="course_id" id="filterCourse"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Courses</option>
        @foreach($courses as $course)
        <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>{{ $course->code }} - {{ $course->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="min-w-[110px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Year</label>
      <select name="current_year" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Years</option>
        @for($i = 1; $i <= 6; $i++)
        <option value="{{ $i }}" {{ request('current_year') == $i ? 'selected' : '' }}>Year {{ $i }}</option>
        @endfor
      </select>
    </div>

    <div class="min-w-[130px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Semester</label>
      <select name="current_semester" class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Semesters</option>
        @for($i = 1; $i <= 12; $i++)
        <option value="{{ $i }}" {{ request('current_semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
        @endfor
      </select>
    </div>

    <div class="flex items-end">
      <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
        Search
      </button>
    </div>
  </form>
</div>

@if ($students->count())
@php
  $maxSemesters = $selectedCourse ? $selectedCourse->duration_years * 2 : 8;
@endphp
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Reg No.</th>
          @for ($i = 1; $i <= $maxSemesters; $i++)
            <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Sem {{ $i }}</th>
          @endfor
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Average</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50" id="studentTableBody">
        @foreach ($students as $student)
        @php
        $totalSem = $student->course ? $student->course->duration_years * 2 : $maxSemesters;
        $semesters = collect([]);
        for ($i = 1; $i <= $maxSemesters; $i++) {
          $sem = $student->attendances->firstWhere('semester', $i);
          $semesters->push($sem?->attendance_percent);
        }
        $nonNull = $semesters->filter(fn($v) => $v !== null);
        $average = $nonNull->count() ? round($nonNull->avg(), 1) : 'N/A';
        @endphp
        <tr class="hover:bg-slate-50/70 transition-colors">
          <td class="px-5 py-3.5 text-sm font-medium text-slate-900">{{ $student->name }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->enrollment_no }}</td>
          @foreach ($semesters as $value)
          <td class="px-5 py-3.5 text-sm">
            @if($value !== null)
              @if($value >= 75)
                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-emerald-100">{{ $value }}%</span>
              @elseif($value >= 60)
                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-amber-100">{{ $value }}%</span>
              @else
                <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-red-100">{{ $value }}%</span>
              @endif
            @else
              <span class="text-slate-400">-</span>
            @endif
          </td>
          @endforeach
          <td class="px-5 py-3.5 text-sm">
            @if(is_numeric($average))
              @if($average >= 75)
                <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-emerald-100">{{ $average }}%</span>
              @elseif($average >= 60)
                <span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-amber-100">{{ $average }}%</span>
              @else
                <span class="inline-flex items-center gap-1.5 bg-red-50 text-red-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-red-100">{{ $average }}%</span>
              @endif
            @else
              <span class="text-slate-400">N/A</span>
            @endif
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@else
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="py-16 text-center">
    <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
    <p class="text-slate-500 font-semibold">No students found</p>
    <p class="text-slate-400 text-sm mt-1">Try adjusting your search criteria.</p>
  </div>
</div>
@endif

<div class="mt-4">
  {{ $students->links() }}
</div>

<script>
  function loadFilterCourses(departmentId) {
    const courseSelect = document.getElementById('filterCourse');
    courseSelect.innerHTML = '<option value="">All Courses</option>';
    if (!departmentId) return;
    fetch(`{{ url('/admin/api/departments') }}/${departmentId}/courses`)
      .then(r => r.json())
      .then(courses => {
        courses.forEach(c => {
          courseSelect.innerHTML += `<option value="${c.id}">${c.code} - ${c.name}</option>`;
        });
      });
  }
</script>
@endsection
