@extends('layouts.lecturer')
@section('title', 'Coursework')

@section('content')
<div class="space-y-6">

  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-900">Coursework</h2>
      <p class="text-slate-500 text-sm mt-1">Manage all your coursework, assignments, and assessments</p>
    </div>
    <button onclick="openModal('addCourseworkModal')"
      class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors flex items-center gap-2">
      <i class="fas fa-plus"></i> Add Coursework
    </button>
  </div>

  <!-- Coursework Cards Grid -->
  @if($courseworks->isNotEmpty())
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @foreach($courseworks as $cw)
    @php
      $typeConfig = [
        'coursework' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Coursework'],
        'assignment' => ['bg' => 'bg-violet-100', 'text' => 'text-violet-700', 'label' => 'Assignment'],
        'quiz'       => ['bg' => 'bg-amber-100',  'text' => 'text-amber-700',   'label' => 'Quiz'],
        'exam'       => ['bg' => 'bg-red-100',     'text' => 'text-red-700',     'label' => 'Exam'],
      ];
      $tc = $typeConfig[$cw->type] ?? $typeConfig['coursework'];
      $isPastDue = $cw->due_date && \Carbon\Carbon::parse($cw->due_date)->isPast();
    @endphp
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-4 hover:shadow-md transition-shadow">

      <!-- Top row: type badge + submissions -->
      <div class="flex items-start justify-between">
        <span class="badge {{ $tc['bg'] }} {{ $tc['text'] }}">
          <i class="fas fa-tag mr-1 text-xs"></i> {{ $tc['label'] }}
        </span>
        <span class="inline-flex items-center gap-1 bg-slate-100 text-slate-600 text-xs font-semibold px-2.5 py-1 rounded-lg">
          <i class="fas fa-file-lines text-xs"></i> {{ $cw->submissions_count ?? 0 }}
        </span>
      </div>

      <!-- Title + Unit -->
      <div>
        <h3 class="text-base font-bold text-slate-900 mb-1">{{ $cw->title }}</h3>
        <p class="text-xs text-slate-500 flex items-center gap-1">
          <i class="fas fa-book-open"></i> {{ $cw->courseUnit->code ?? 'N/A' }} — {{ $cw->courseUnit->name ?? '' }}
        </p>
      </div>

      <!-- Meta -->
      <div class="flex items-center justify-between text-xs text-slate-500">
        <span class="flex items-center gap-1 {{ $isPastDue ? 'text-red-500 font-semibold' : '' }}">
          <i class="fas fa-calendar {{ $isPastDue ? 'text-red-400' : '' }}"></i>
          {{ $cw->due_date ? \Carbon\Carbon::parse($cw->due_date)->format('d M Y') : 'No due date' }}
          @if($isPastDue) <span class="badge bg-red-100 text-red-600 ml-1">Past Due</span> @endif
        </span>
        <span class="flex items-center gap-1">
          <i class="fas fa-star text-amber-400"></i> {{ $cw->max_marks }} marks
        </span>
      </div>

      <!-- Actions -->
      <div class="flex gap-2 pt-1 border-t border-slate-100">
        <a href="{{ route('lecturer.coursework.submissions', $cw->id) }}"
          class="flex-1 text-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-3 py-2 rounded-xl text-xs transition-colors flex items-center justify-center gap-1.5">
          <i class="fas fa-eye"></i> View Submissions
        </a>
        <button onclick="confirmDeleteCoursework({{ $cw->id }})"
          class="w-9 h-9 flex items-center justify-center bg-red-50 hover:bg-red-100 text-red-500 rounded-xl transition-colors">
          <i class="fas fa-trash text-xs"></i>
        </button>
        <form id="delete-cw-{{ $cw->id }}" method="POST" action="{{ route('lecturer.coursework.destroy', $cw->id) }}" class="hidden">
          @csrf @method('DELETE')
        </form>
      </div>
    </div>
    @endforeach
  </div>

  @else
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-16 text-center">
    <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4 mx-auto">
      <i class="fas fa-clipboard text-slate-400 text-2xl"></i>
    </div>
    <h3 class="text-base font-bold text-slate-700 mb-1">No Coursework Yet</h3>
    <p class="text-sm text-slate-400 max-w-xs mx-auto mb-5">Start by creating your first coursework item.</p>
    <button onclick="openModal('addCourseworkModal')"
      class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition-colors inline-flex items-center gap-2">
      <i class="fas fa-plus"></i> Add Coursework
    </button>
  </div>
  @endif

</div>

<!-- Add Coursework Modal -->
<div id="addCourseworkModal" class="modal-overlay">
  <div class="modal-box">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h3 class="text-lg font-bold text-slate-900">Add Coursework</h3>
        <p class="text-xs text-slate-400 mt-0.5">Create a new assessment for your students</p>
      </div>
      <button onclick="closeModal('addCourseworkModal')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
        <i class="fas fa-times text-sm"></i>
      </button>
    </div>

    <form method="POST" action="{{ route('lecturer.coursework.store') }}" class="space-y-4">
      @csrf

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Course Unit <span class="text-red-500">*</span></label>
        <select name="course_unit_id" required
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
          <option value="">Select Course Unit</option>
          @foreach($units as $unit)
            <option value="{{ $unit->id }}">{{ $unit->code }} — {{ $unit->name }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Title <span class="text-red-500">*</span></label>
        <input type="text" name="title" required placeholder="e.g. Mid-Semester Assignment"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Description</label>
        <textarea name="description" rows="3" placeholder="Brief description of the coursework..."
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 resize-none"></textarea>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Type <span class="text-red-500">*</span></label>
          <select name="type" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
            <option value="coursework">Coursework</option>
            <option value="assignment">Assignment</option>
            <option value="quiz">Quiz</option>
            <option value="exam">Exam</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Max Marks <span class="text-red-500">*</span></label>
          <input type="number" name="max_marks" required min="1" placeholder="100"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Due Date</label>
        <input type="datetime-local" name="due_date"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
      </div>

      <div class="flex gap-3 pt-2">
        <button type="button" onclick="closeModal('addCourseworkModal')"
          class="flex-1 border border-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
          Cancel
        </button>
        <button type="submit"
          class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
          Create Coursework
        </button>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  function confirmDeleteCoursework(id) {
    Swal.fire({
      title: 'Delete Coursework?',
      text: 'All submissions for this coursework will also be deleted.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, Delete',
      cancelButtonText: 'Cancel',
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#94a3b8',
    }).then(result => {
      if (result.isConfirmed) {
        document.getElementById(`delete-cw-${id}`).submit();
      }
    });
  }
</script>
@endpush
