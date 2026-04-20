@extends('layouts.lecturer')
@section('title', 'Course Units')

@section('content')
<div class="space-y-6">

  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-900">Course Units</h2>
      <p class="text-slate-500 text-sm mt-1">Manage your assigned course units</p>
    </div>
    <button onclick="openModal('addUnitModal')"
      class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors flex items-center gap-2">
      <i class="fas fa-plus"></i> Add Course Unit
    </button>
  </div>

  <!-- Table Card -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

    @if($units->isNotEmpty())
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">#</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Code</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Course</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Year</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Sem</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Credits</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Academic Year</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          @foreach($units as $index => $unit)
          <tr class="hover:bg-slate-50/60 transition-colors">
            <td class="px-6 py-4 text-sm text-slate-400 font-medium">{{ $index + 1 }}</td>
            <td class="px-6 py-4">
              <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg font-mono">
                {{ $unit->code }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm font-semibold text-slate-800">{{ $unit->name }}</td>
            <td class="px-6 py-4 text-sm text-slate-600">{{ $unit->course->name ?? 'N/A' }}</td>
            <td class="px-6 py-4 text-sm text-slate-600">Year {{ $unit->year }}</td>
            <td class="px-6 py-4 text-sm text-slate-600">Sem {{ $unit->semester }}</td>
            <td class="px-6 py-4">
              <span class="badge bg-sky-100 text-sky-700">{{ $unit->credit_units }} CU</span>
            </td>
            <td class="px-6 py-4 text-sm text-slate-500">{{ $unit->academic_year }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <button onclick='openEditModal(@json($unit))'
                  class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition-colors">
                  <i class="fas fa-pen"></i> Edit
                </button>
                <button onclick="confirmDelete({{ $unit->id }})"
                  class="inline-flex items-center gap-1 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                  <i class="fas fa-trash"></i> Delete
                </button>
                <form id="delete-unit-{{ $unit->id }}" method="POST" action="{{ route('lecturer.course-units.destroy', $unit->id) }}" class="hidden">
                  @csrf @method('DELETE')
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="flex flex-col items-center justify-center py-20 text-center">
      <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
        <i class="fas fa-book-open text-slate-400 text-2xl"></i>
      </div>
      <h3 class="text-base font-bold text-slate-700 mb-1">No Course Units</h3>
      <p class="text-sm text-slate-400 max-w-xs mb-4">You haven't added any course units yet.</p>
      <button onclick="openModal('addUnitModal')"
        class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors flex items-center gap-2">
        <i class="fas fa-plus"></i> Add First Course Unit
      </button>
    </div>
    @endif
  </div>

</div>

<!-- Add Course Unit Modal -->
<div id="addUnitModal" class="modal-overlay">
  <div class="modal-box">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h3 class="text-lg font-bold text-slate-900">Add Course Unit</h3>
        <p class="text-xs text-slate-400 mt-0.5">Fill in the details below</p>
      </div>
      <button onclick="closeModal('addUnitModal')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
        <i class="fas fa-times text-sm"></i>
      </button>
    </div>

    <form method="POST" action="{{ route('lecturer.course-units.store') }}" class="space-y-4">
      @csrf
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Unit Name <span class="text-red-500">*</span></label>
          <input type="text" name="name" required placeholder="e.g. Introduction to Computing"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Unit Code <span class="text-red-500">*</span></label>
          <input type="text" name="code" required placeholder="e.g. CS101"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Course <span class="text-red-500">*</span></label>
        <select name="course_id" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
          <option value="">Select Course</option>
          @foreach($courses as $course)
            <option value="{{ $course->id }}">{{ $course->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Year <span class="text-red-500">*</span></label>
          <select name="year" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
            @for($i = 1; $i <= 5; $i++)
              <option value="{{ $i }}">Year {{ $i }}</option>
            @endfor
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Semester <span class="text-red-500">*</span></label>
          <select name="semester" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
            <option value="1">Semester 1</option>
            <option value="2">Semester 2</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Credits <span class="text-red-500">*</span></label>
          <input type="number" name="credit_units" required min="1" max="6" placeholder="3"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Academic Year <span class="text-red-500">*</span></label>
        <input type="text" name="academic_year" required placeholder="e.g. 2024/2025"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
      </div>

      <div class="flex gap-3 pt-2">
        <button type="button" onclick="closeModal('addUnitModal')"
          class="flex-1 border border-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
          Cancel
        </button>
        <button type="submit"
          class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
          Add Course Unit
        </button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Course Unit Modal -->
<div id="editUnitModal" class="modal-overlay">
  <div class="modal-box">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h3 class="text-lg font-bold text-slate-900">Edit Course Unit</h3>
        <p class="text-xs text-slate-400 mt-0.5">Update the unit details</p>
      </div>
      <button onclick="closeModal('editUnitModal')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
        <i class="fas fa-times text-sm"></i>
      </button>
    </div>

    <form id="editUnitForm" method="POST" action="" class="space-y-4">
      @csrf @method('PUT')
      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Unit Name <span class="text-red-500">*</span></label>
          <input type="text" id="editName" name="name" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Unit Code <span class="text-red-500">*</span></label>
          <input type="text" id="editCode" name="code" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Course <span class="text-red-500">*</span></label>
        <select id="editCourse" name="course_id" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
          @foreach($courses as $course)
            <option value="{{ $course->id }}">{{ $course->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="grid grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Year</label>
          <select id="editYear" name="year" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
            @for($i = 1; $i <= 5; $i++)
              <option value="{{ $i }}">Year {{ $i }}</option>
            @endfor
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Semester</label>
          <select id="editSemester" name="semester" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
            <option value="1">Semester 1</option>
            <option value="2">Semester 2</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Credits</label>
          <input type="number" id="editCredits" name="credit_units" required min="1" max="6"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Academic Year</label>
        <input type="text" id="editAcademicYear" name="academic_year" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
      </div>

      <div class="flex gap-3 pt-2">
        <button type="button" onclick="closeModal('editUnitModal')"
          class="flex-1 border border-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
          Cancel
        </button>
        <button type="submit"
          class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
          Save Changes
        </button>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  function openEditModal(unit) {
    document.getElementById('editUnitForm').action = `/lecturer/course-units/${unit.id}`;
    document.getElementById('editName').value = unit.name;
    document.getElementById('editCode').value = unit.code;
    document.getElementById('editCourse').value = unit.course_id;
    document.getElementById('editYear').value = unit.year;
    document.getElementById('editSemester').value = unit.semester;
    document.getElementById('editCredits').value = unit.credit_units;
    document.getElementById('editAcademicYear').value = unit.academic_year;
    openModal('editUnitModal');
  }

  function confirmDelete(id) {
    Swal.fire({
      title: 'Delete Course Unit?',
      text: 'This will also remove all associated coursework and submissions.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, Delete',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#94a3b8',
    }).then(result => {
      if (result.isConfirmed) {
        document.getElementById(`delete-unit-${id}`).submit();
      }
    });
  }
</script>
@endpush
