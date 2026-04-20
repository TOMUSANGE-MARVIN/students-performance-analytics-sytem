@extends('layouts.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Generate Student Report</h1>
    <p class="text-slate-400 text-sm mt-0.5">Search for students and download their reports as PDF</p>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <form method="GET" action="{{ route('admin.report') }}" class="flex flex-wrap items-end gap-4">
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

@if (Auth::user()->role === 'super_admin')
@if ($students->count())
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">Bulk Download — Select Sections</p>
  <form method="POST" action="{{ route('admin.report.generateAll') }}">
    @csrf

    <!-- Preserve filter values -->
    <input type="hidden" name="search" value="{{ request('search') }}">
    <input type="hidden" name="department_id" value="{{ request('department_id') }}">
    <input type="hidden" name="course_id" value="{{ request('course_id') }}">
    <input type="hidden" name="academic_year" value="{{ request('academic_year') }}">
    <input type="hidden" name="current_year" value="{{ request('current_year') }}">
    <input type="hidden" name="current_semester" value="{{ request('current_semester') }}">

    <div class="grid grid-cols-2 md:grid-cols-3 gap-2 mb-4 text-sm text-slate-700">
      <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="sections[]" value="basic" checked class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
        Basic Info
      </label>
      <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="sections[]" value="contact" checked class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
        Contact
      </label>
      <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="sections[]" value="results" checked class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
        Results
      </label>
      <label class="flex items-center gap-2 cursor-pointer">
        <input type="checkbox" name="sections[]" value="summary" checked class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
        Summary
      </label>
    </div>

    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
      Download All Reports (ZIP)
    </button>
  </form>
</div>
@endif
@endif

@if ($students->count())
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Enrollment No.</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        @foreach($students as $student)
        <tr class="hover:bg-slate-50/70 transition-colors">
          <td class="px-5 py-3.5 text-sm font-medium text-slate-900">{{ $student->name }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->enrollment_no }}</td>
          <td class="px-5 py-3.5 text-sm">
            <!-- @if (Auth::user()->role === 'super_admin')
            <button onclick="openReportModal({{ $student->id }})" class="bg-[#16a34a] text-white px-4 py-2 rounded hover:bg-[#15803d] transition-colors">
              Generate
            </button>
            @else
            <p class="text-sm text-gray-500">Only super admins can download reports.</p>
            @endif -->
            <button onclick="openReportModal({{ $student->id }})" class="text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-lg transition-colors">
              Generate
            </button>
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
    <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    <p class="text-slate-500 font-semibold">No students found</p>
    <p class="text-slate-400 text-sm mt-1">Try adjusting your search criteria.</p>
  </div>
</div>
@endif

<div class="mt-4">
  {{ $students->links() }}
</div>

<!-- Report Sections Modal -->
<div id="reportModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50">
  <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Select Report Sections</h2>
      <button onclick="closeReportModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="p-6 space-y-4">
      <form id="generateReportForm">
        <input type="hidden" name="student_id" id="reportStudentId">
        <div class="grid grid-cols-2 gap-3 mb-4 text-sm text-slate-700">
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="sections[]" value="basic" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
            Basic Info
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="sections[]" value="contact" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
            Contact
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="sections[]" value="results" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
            Results
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="sections[]" value="summary" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
            Summary
          </label>
          <label class="col-span-2 flex items-center gap-2 cursor-pointer mt-1 pt-3 border-t border-slate-100">
            <input type="checkbox" id="selectAllSections" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
            <strong class="text-slate-700">Select All</strong>
          </label>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" onclick="closeReportModal()" class="text-xs font-semibold text-slate-500 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">Cancel</button>
          <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Download</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function openReportModal(studentId) {
    document.getElementById('reportStudentId').value = studentId;
    document.getElementById('reportModal').classList.remove('hidden');
  }

  function closeReportModal() {
    document.getElementById('reportModal').classList.add('hidden');
  }

  document.getElementById('generateReportForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const studentId = formData.get('student_id');

    fetch(`{{ route('admin.report.generate') }}`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: formData
      })
      .then(response => {
        if (!response.ok) throw new Error('Failed to download file');
        return response.blob();
      })
      .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `student_${studentId}_report.pdf`;
        link.click();
        closeReportModal();
      })
      .catch(error => {
        alert("Report generation failed: " + error.message);
      });
  });

  document.getElementById('selectAllSections').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('input[name="sections[]"]');
    checkboxes.forEach(cb => cb.checked = this.checked);
  });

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
