@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Student Contacts</h1>
    <p class="text-slate-400 text-sm mt-0.5">View student and parent contact information</p>
  </div>
</div>

<div class="flex items-start gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm">
  <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  <span><strong>Note:</strong> Contacts data is view-only here. To make changes, use the <a href="{{ route('admin.students') }}" class="underline font-semibold hover:text-emerald-800">Students</a> section.</span>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <form method="GET" action="{{ route('admin.contacts') }}" class="flex flex-wrap items-end gap-4">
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

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Reg No</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Department</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Student Mobile</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Father Mobile</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        @forelse($contacts as $student)
        <tr class="hover:bg-slate-50/70 transition-colors">
          <td class="px-5 py-3.5 text-sm font-medium text-slate-900">{{ $student->name }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->enrollment_no }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->departmentModel->code ?? '-' }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->contact->student_mobile ?? '-' }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->contact->father_mobile ?? '-' }}</td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="px-5 py-16 text-center">
            <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            <p class="text-slate-500 font-semibold">No contacts found</p>
            <p class="text-slate-400 text-sm mt-1">Try adjusting your search criteria.</p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<div class="mt-4">
  {{ $contacts->links() }}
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
