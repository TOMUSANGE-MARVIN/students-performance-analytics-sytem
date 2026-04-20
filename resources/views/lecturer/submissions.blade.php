@extends('layouts.lecturer')
@section('title', 'Submissions')

@section('content')
<div class="space-y-6">

  <!-- Breadcrumb -->
  <nav class="flex items-center gap-2 text-sm text-slate-500">
    <a href="{{ route('lecturer.coursework') }}" class="hover:text-emerald-600 transition-colors font-medium">Coursework</a>
    <i class="fas fa-chevron-right text-xs text-slate-300"></i>
    <span class="text-slate-800 font-semibold">{{ $coursework->title }}</span>
  </nav>

  <!-- Coursework Info Card -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <div class="flex items-start justify-between flex-wrap gap-4">
      <div class="flex items-start gap-4">
        @php
          $typeConfig = [
            'coursework' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'icon' => 'fa-clipboard'],
            'assignment' => ['bg' => 'bg-violet-100',  'text' => 'text-violet-700',  'icon' => 'fa-file-pen'],
            'quiz'       => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'icon' => 'fa-question-circle'],
            'exam'       => ['bg' => 'bg-red-100',     'text' => 'text-red-700',     'icon' => 'fa-file-lines'],
          ];
          $tc = $typeConfig[$coursework->type] ?? $typeConfig['coursework'];
        @endphp
        <div class="w-12 h-12 rounded-xl {{ $tc['bg'] }} flex items-center justify-center flex-shrink-0">
          <i class="fas {{ $tc['icon'] }} {{ $tc['text'] }} text-lg"></i>
        </div>
        <div>
          <h2 class="text-xl font-bold text-slate-900">{{ $coursework->title }}</h2>
          <div class="flex items-center flex-wrap gap-3 mt-2">
            <span class="badge {{ $tc['bg'] }} {{ $tc['text'] }}">{{ ucfirst($coursework->type) }}</span>
            <span class="text-xs text-slate-500 flex items-center gap-1">
              <i class="fas fa-book-open text-slate-400"></i>
              {{ $coursework->courseUnit->code ?? 'N/A' }} — {{ $coursework->courseUnit->name ?? '' }}
            </span>
            @if($coursework->due_date)
            <span class="text-xs {{ \Carbon\Carbon::parse($coursework->due_date)->isPast() ? 'text-red-500 font-semibold' : 'text-slate-500' }} flex items-center gap-1">
              <i class="fas fa-calendar"></i>
              Due: {{ \Carbon\Carbon::parse($coursework->due_date)->format('d M Y, H:i') }}
            </span>
            @endif
            <span class="text-xs text-slate-500 flex items-center gap-1">
              <i class="fas fa-star text-amber-400"></i> Max: {{ $coursework->max_marks }} marks
            </span>
          </div>
        </div>
      </div>
      <div class="text-right">
        <p class="text-3xl font-bold text-emerald-600">{{ $submissions->where('status', '!=', 'not_submitted')->count() }}</p>
        <p class="text-xs text-slate-400 mt-0.5">Submitted</p>
      </div>
    </div>
  </div>

  <!-- Submissions Table -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h3 class="text-base font-bold text-slate-900">Student Submissions</h3>
        <p class="text-xs text-slate-400 mt-0.5">Mark and provide feedback for each submission</p>
      </div>
      <span class="badge bg-sky-100 text-sky-700">
        {{ $submissions->count() }} {{ Str::plural('submission', $submissions->count()) }}
      </span>
    </div>

    @if($submissions->isNotEmpty())
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">#</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Student</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Enrollment No</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Submitted At</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Status</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Marks</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          @foreach($submissions as $index => $sub)
          <tr class="hover:bg-slate-50/60 transition-colors">
            <td class="px-6 py-4 text-sm text-slate-400 font-medium">{{ $index + 1 }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                  {{ substr($sub->student->name ?? 'S', 0, 1) }}
                </div>
                <span class="text-sm font-semibold text-slate-800">{{ $sub->student->name ?? 'Unknown' }}</span>
              </div>
            </td>
            <td class="px-6 py-4">
              <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg font-mono">
                {{ $sub->student->enrollment_no ?? 'N/A' }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm text-slate-500">
              {{ $sub->submitted_at ? \Carbon\Carbon::parse($sub->submitted_at)->format('d M Y, H:i') : '—' }}
            </td>
            <td class="px-6 py-4">
              @if($sub->status === 'marked')
                <span class="badge bg-emerald-100 text-emerald-700"><i class="fas fa-check mr-1"></i> Marked</span>
              @elseif($sub->status === 'late')
                <span class="badge bg-red-100 text-red-700"><i class="fas fa-clock mr-1"></i> Late</span>
              @else
                <span class="badge bg-sky-100 text-sky-700"><i class="fas fa-file mr-1"></i> Submitted</span>
              @endif
            </td>
            <td class="px-6 py-4">
              @if($sub->marks_awarded !== null)
                <span class="text-sm font-bold text-emerald-600">{{ $sub->marks_awarded }}/{{ $coursework->max_marks }}</span>
              @else
                <span class="text-sm text-slate-300">—</span>
              @endif
            </td>
            <td class="px-6 py-4">
              <button onclick="openMarkModal({{ $sub->id }}, '{{ addslashes($sub->student->name ?? 'Student') }}', {{ $sub->marks_awarded ?? 'null' }}, '{{ addslashes($sub->feedback ?? '') }}')"
                class="inline-flex items-center gap-1.5 text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg transition-colors">
                <i class="fas fa-pen-to-square"></i> {{ $sub->status === 'marked' ? 'Re-Mark' : 'Mark' }}
              </button>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="flex flex-col items-center justify-center py-16 text-center">
      <div class="w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center mb-3">
        <i class="fas fa-inbox text-slate-400 text-2xl"></i>
      </div>
      <h3 class="text-sm font-bold text-slate-700 mb-1">No Submissions Yet</h3>
      <p class="text-xs text-slate-400">Students haven't submitted this coursework yet.</p>
    </div>
    @endif
  </div>

  <!-- Not Submitted Section -->
  @if($notSubmitted->isNotEmpty())
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <button onclick="toggleNotSubmitted()" class="w-full px-6 py-4 flex items-center justify-between text-left hover:bg-slate-50 transition-colors">
      <div class="flex items-center gap-3">
        <span class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center">
          <i class="fas fa-user-xmark text-slate-500 text-sm"></i>
        </span>
        <div>
          <p class="text-sm font-bold text-slate-700">Not Submitted ({{ $notSubmitted->count() }})</p>
          <p class="text-xs text-slate-400">Students who haven't submitted yet</p>
        </div>
      </div>
      <i id="notSubmittedIcon" class="fas fa-chevron-down text-slate-400 text-sm transition-transform"></i>
    </button>
    <div id="notSubmittedList" class="hidden border-t border-slate-100">
      <div class="px-6 py-4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
        @foreach($notSubmitted as $student)
        <div class="flex items-center gap-2.5 py-2 px-3 bg-slate-50 rounded-xl">
          <div class="w-7 h-7 rounded-full bg-gradient-to-br from-slate-400 to-slate-600 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
            {{ substr($student->name, 0, 1) }}
          </div>
          <div>
            <p class="text-xs font-semibold text-slate-700">{{ $student->name }}</p>
            <p class="text-xs text-slate-400">{{ $student->enrollment_no ?? 'N/A' }}</p>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>
  @endif

</div>

<!-- Mark Modal -->
<div id="markModal" class="modal-overlay">
  <div class="modal-box max-w-md">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h3 class="text-lg font-bold text-slate-900">Award Marks</h3>
        <p id="markStudentName" class="text-xs text-slate-400 mt-0.5"></p>
      </div>
      <button onclick="closeModal('markModal')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
        <i class="fas fa-times text-sm"></i>
      </button>
    </div>

    <form
      id="markForm"
      method="POST"
      action="{{ route('lecturer.marks.award', ['submission' => '__SUBMISSION_ID__']) }}"
      data-action-template="{{ route('lecturer.marks.award', ['submission' => '__SUBMISSION_ID__']) }}"
      class="space-y-4">
      @csrf
      <input type="hidden" id="markSubmissionId" name="submission_id">

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">
          Marks Awarded <span class="text-slate-400">(out of {{ $coursework->max_marks }})</span>
          <span class="text-red-500">*</span>
        </label>
        <input type="number" id="markMarks" name="marks_awarded" required
          min="0" max="{{ $coursework->max_marks }}" step="0.5"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100">
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Feedback / Comments</label>
        <textarea id="markFeedback" name="feedback" rows="4"
          placeholder="Provide constructive feedback for the student..."
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 resize-none"></textarea>
      </div>

      <div class="flex gap-3 pt-2">
        <button type="button" onclick="closeModal('markModal')"
          class="flex-1 border border-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
          Cancel
        </button>
        <button type="submit"
          class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
          <i class="fas fa-check mr-1.5"></i> Award Marks
        </button>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  function openMarkModal(submissionId, studentName, currentMarks, currentFeedback) {
    const markForm = document.getElementById('markForm');
    markForm.action = markForm.dataset.actionTemplate.replace('__SUBMISSION_ID__', submissionId);
    document.getElementById('markSubmissionId').value = submissionId;
    document.getElementById('markStudentName').textContent = 'Marking: ' + studentName;
    document.getElementById('markMarks').value = currentMarks !== null ? currentMarks : '';
    document.getElementById('markFeedback').value = currentFeedback || '';
    openModal('markModal');
  }

  function toggleNotSubmitted() {
    const list = document.getElementById('notSubmittedList');
    const icon = document.getElementById('notSubmittedIcon');
    list.classList.toggle('hidden');
    icon.classList.toggle('rotate-180');
  }
</script>
@endpush
