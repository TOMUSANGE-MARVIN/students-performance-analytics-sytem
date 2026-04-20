@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Students Basic Info</h1>
    <p class="text-slate-400 text-sm mt-0.5">View detailed profile information for each student</p>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <form method="GET" action="{{ route('admin.basicinfo') }}" class="flex flex-wrap items-end gap-4">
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
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Reg No.</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Department</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Course</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        @foreach($students as $student)
        <tr class="hover:bg-slate-50/70 transition-colors">
          <td class="px-5 py-3.5 text-sm font-medium text-slate-900">{{ $student->name }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->enrollment_no }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->departmentModel->code ?? '-' }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->course->code ?? '-' }}</td>
          <td class="px-5 py-3.5 text-sm">
            <button onclick="viewStudentInfo({{ $student->id }})" class="text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-lg transition-colors">View</button>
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
    <svg class="w-10 h-10 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
    <p class="text-slate-500 font-semibold">No students found</p>
    <p class="text-slate-400 text-sm mt-1">Try adjusting your search criteria.</p>
  </div>
</div>
@endif

<div class="mt-4">
  {{ $students->links() }}
</div>

<!-- Modal -->
<div id="basicInfoModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50">
  <div class="bg-white rounded-2xl w-full max-w-2xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Student Information</h2>
      <button onclick="closeBasicInfoModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
      </button>
    </div>
    <div id="studentInfoContent" class="p-6 space-y-4 overflow-y-auto text-sm text-slate-700">
      <!-- Section 1: Basic Info -->
      <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">Basic Information</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <div><span class="font-semibold text-slate-500">Name:</span> <span class="text-slate-900" id="info_name">-</span></div>
          <div><span class="font-semibold text-slate-500">Reg No:</span> <span class="text-slate-900" id="info_enrollment_no">-</span></div>
          <div><span class="font-semibold text-slate-500">Department:</span> <span class="text-slate-900" id="info_department">-</span></div>
          <div><span class="font-semibold text-slate-500">Course:</span> <span class="text-slate-900" id="info_course">-</span></div>
          <div><span class="font-semibold text-slate-500">Academic Year:</span> <span class="text-slate-900" id="info_academic_year">-</span></div>
          <div><span class="font-semibold text-slate-500">Year:Semester:</span> <span class="text-slate-900" id="info_year_semester">-</span></div>
          <div><span class="font-semibold text-slate-500">Division:</span> <span class="text-slate-900" id="info_division">-</span></div>
          <div><span class="font-semibold text-slate-500">DOB:</span> <span class="text-slate-900" id="info_dob">-</span></div>
          <div><span class="font-semibold text-slate-500">Email:</span> <span class="text-slate-900" id="info_email">-</span></div>
        </div>
      </div>

      <!-- Section 2: Personal Info -->
      <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">Personal Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <div><span class="font-semibold text-slate-500">Gender:</span> <span class="text-slate-900" id="info_gender">-</span></div>
          <div><span class="font-semibold text-slate-500">Address:</span> <span class="text-slate-900" id="info_address">-</span></div>
        </div>
      </div>

      <!-- Section 3: Contact Info -->
      <div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
        <h3 class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-3">Contact</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <div><span class="font-semibold text-slate-500">Student Mobile:</span> <span class="text-slate-900" id="info_student_mobile">-</span></div>
          <div><span class="font-semibold text-slate-500">Father Mobile:</span> <span class="text-slate-900" id="info_father_mobile">-</span></div>
        </div>
      </div>
    </div>
  </div>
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

  function viewStudentInfo(id) {
    fetch(`basic-info/${id}`)
      .then(res => res.json())
      .then(data => {
        document.getElementById('info_name').textContent = data.name ?? '-';
        document.getElementById('info_enrollment_no').textContent = data.enrollment_no ?? '-';
        document.getElementById('info_department').textContent = data.department_model?.name ?? data.department ?? '-';
        document.getElementById('info_course').textContent = data.course?.name ?? '-';
        document.getElementById('info_academic_year').textContent = data.academic_year ?? '-';
        document.getElementById('info_year_semester').textContent = (data.current_year && data.current_semester) ? data.current_year + ':' + data.current_semester : '-';
        document.getElementById('info_division').textContent = data.division ?? '-';
        document.getElementById('info_dob').textContent = data.dob ?? '-';
        document.getElementById('info_email').textContent = data.email ?? '-';
        document.getElementById('info_gender').textContent = data.gender ?? '-';
        document.getElementById('info_address').textContent = data.address ?? '-';
        document.getElementById('info_student_mobile').textContent = data.contact?.student_mobile ?? '-';
        document.getElementById('info_father_mobile').textContent = data.contact?.father_mobile ?? '-';

        document.getElementById('basicInfoModal').classList.remove('hidden');
      });
  }

  function closeBasicInfoModal() {
    document.getElementById('basicInfoModal').classList.add('hidden');
  }
</script>
@endsection
