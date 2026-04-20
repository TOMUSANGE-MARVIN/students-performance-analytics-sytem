@extends('layouts.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Courses</h1>
    <p class="text-slate-400 text-sm mt-0.5">Manage courses offered by each department</p>
  </div>
  <button onclick="openAddModal()"
    class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm flex items-center gap-2">
    <i class="fas fa-plus text-xs"></i> Add Course
  </button>
</div>

{{-- Filters --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
  <form method="GET" action="{{ route('admin.courses.index') }}" class="flex flex-wrap items-end gap-4">
    <div class="flex-1 min-w-[200px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Search</label>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Search by name or code"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
    </div>
    <div class="min-w-[200px]">
      <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department</label>
      <select name="department_id"
        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        <option value="">All Departments</option>
        @foreach($departments as $dept)
        <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>
          {{ $dept->code }} — {{ $dept->name }}
        </option>
        @endforeach
      </select>
    </div>
    <div class="flex items-end">
      <button type="submit"
        class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
        Search
      </button>
    </div>
  </form>
</div>

{{-- Table --}}
@if($courses->count())
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full">
      <thead class="bg-slate-50 border-b border-slate-100">
        <tr>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">#</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Code</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Department</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Type</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Duration</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Students</th>
          <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-50">
        @foreach($courses as $i => $course)
        <tr class="hover:bg-slate-50/70 transition-colors">
          <td class="px-5 py-3.5 text-sm text-slate-400">{{ $courses->firstItem() + $i }}</td>
          <td class="px-5 py-3.5 text-sm font-mono font-semibold text-emerald-700">{{ $course->code }}</td>
          <td class="px-5 py-3.5 text-sm font-medium text-slate-900">{{ $course->name }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-600">{{ $course->department->name ?? '—' }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-500">{{ $course->course_type ?? '—' }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-500">{{ $course->duration_years }} yr{{ $course->duration_years != 1 ? 's' : '' }}</td>
          <td class="px-5 py-3.5 text-sm text-slate-500">{{ $course->students_count ?? $course->students()->count() }}</td>
          <td class="px-5 py-3.5 text-sm flex items-center gap-2">
            <button onclick="openEditModal({{ $course->id }}, {{ $course->department_id }}, '{{ addslashes($course->name) }}', '{{ addslashes($course->code) }}', '{{ addslashes($course->course_type ?? '') }}', {{ $course->duration_years }})"
              class="text-xs font-semibold text-sky-700 bg-sky-50 hover:bg-sky-100 border border-sky-200 px-3 py-1.5 rounded-lg transition-colors">
              Edit
            </button>
            <button onclick="deleteCourse({{ $course->id }}, '{{ addslashes($course->name) }}')"
              class="text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 px-3 py-1.5 rounded-lg transition-colors">
              Delete
            </button>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<div class="mt-4">{{ $courses->links() }}</div>

@else
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
  <div class="py-16 text-center">
    <i class="fas fa-book-open text-3xl text-slate-300 mb-3"></i>
    <p class="text-slate-500 font-semibold">No courses found</p>
    <p class="text-slate-400 text-sm mt-1">Click "Add Course" to create your first course.</p>
  </div>
</div>
@endif

{{-- ── Add Modal ── --}}
<div id="addModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50">
  <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Add Course</h2>
      <button onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.courses.store') }}" class="p-6 space-y-4">
      @csrf
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department <span class="text-red-500">*</span></label>
        <select name="department_id" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          <option value="">Select Department</option>
          @foreach($departments as $dept)
          <option value="{{ $dept->id }}">{{ $dept->code }} — {{ $dept->name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course Name <span class="text-red-500">*</span></label>
        <input type="text" name="name" required placeholder="e.g. Bachelor of Science in Computer Science"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course Code <span class="text-red-500">*</span></label>
          <input type="text" name="code" required placeholder="e.g. BSC-CS"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
        </div>
        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Duration (Years) <span class="text-red-500">*</span></label>
          <select name="duration_years" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
            @for($y = 1; $y <= 6; $y++)
            <option value="{{ $y }}" {{ $y == 3 ? 'selected' : '' }}>{{ $y }} Year{{ $y > 1 ? 's' : '' }}</option>
            @endfor
          </select>
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course Type</label>
        <input type="text" name="course_type" placeholder="e.g. Undergraduate, Postgraduate"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeAddModal()"
          class="text-xs font-semibold text-slate-500 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-4 py-2 rounded-lg transition-colors">
          Cancel
        </button>
        <button type="submit"
          class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-xl transition-colors text-sm">
          Save Course
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ── Edit Modal ── --}}
<div id="editModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center z-50">
  <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden">
    <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
      <h2 class="text-lg font-bold text-slate-900">Edit Course</h2>
      <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
      </button>
    </div>
    <form id="editForm" method="POST" action="" class="p-6 space-y-4">
      @csrf
      @method('PUT')
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department <span class="text-red-500">*</span></label>
        <select id="edit_department_id" name="department_id" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          <option value="">Select Department</option>
          @foreach($departments as $dept)
          <option value="{{ $dept->id }}">{{ $dept->code }} — {{ $dept->name }}</option>
          @endforeach
        </select>
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course Name <span class="text-red-500">*</span></label>
        <input type="text" id="edit_name" name="name" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course Code <span class="text-red-500">*</span></label>
          <input type="text" id="edit_code" name="code" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
        </div>
        <div>
          <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Duration (Years) <span class="text-red-500">*</span></label>
          <select id="edit_duration_years" name="duration_years" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
            @for($y = 1; $y <= 6; $y++)
            <option value="{{ $y }}">{{ $y }} Year{{ $y > 1 ? 's' : '' }}</option>
            @endfor
          </select>
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course Type</label>
        <input type="text" id="edit_course_type" name="course_type" placeholder="e.g. Undergraduate, Postgraduate"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition" />
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeEditModal()"
          class="text-xs font-semibold text-slate-500 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-4 py-2 rounded-lg transition-colors">
          Cancel
        </button>
        <button type="submit"
          class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-xl transition-colors text-sm">
          Update Course
        </button>
      </div>
    </form>
  </div>
</div>

{{-- Delete form (hidden) --}}
<form id="deleteForm" method="POST" action="" class="hidden">
  @csrf
  @method('DELETE')
</form>

<script>
  function openAddModal() {
    document.getElementById('addModal').classList.remove('hidden');
  }
  function closeAddModal() {
    document.getElementById('addModal').classList.add('hidden');
  }

  function openEditModal(id, deptId, name, code, courseType, durationYears) {
    document.getElementById('editForm').action = `/admin/courses/${id}`;
    document.getElementById('edit_department_id').value = deptId;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_code').value = code;
    document.getElementById('edit_course_type').value = courseType;
    document.getElementById('edit_duration_years').value = durationYears;
    document.getElementById('editModal').classList.remove('hidden');
  }
  function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
  }

  function deleteCourse(id, name) {
    Swal.fire({
      title: 'Delete Course?',
      text: `"${name}" will be permanently removed.`,
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete',
      cancelButtonText: 'Cancel',
    }).then(result => {
      if (result.isConfirmed) {
        const form = document.getElementById('deleteForm');
        form.action = `/admin/courses/${id}`;
        form.submit();
      }
    });
  }

  // Close modals on backdrop click
  ['addModal', 'editModal'].forEach(id => {
    document.getElementById(id).addEventListener('click', function(e) {
      if (e.target === this) this.classList.add('hidden');
    });
  });
</script>

@endsection
