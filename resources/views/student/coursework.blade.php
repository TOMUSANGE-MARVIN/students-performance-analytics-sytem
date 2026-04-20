@extends('layouts.student')
@section('title', 'My Coursework')

@section('content')
<div class="space-y-6">

  <!-- Page Header -->
  <div>
    <h2 class="text-2xl font-bold text-slate-900">My Coursework</h2>
    <p class="text-slate-500 text-sm mt-1">Track and submit your coursework assignments</p>
  </div>

  <!-- Filter Tabs -->
  @php
    $activeTab = request('tab', 'all');
    $tabs = [
      'all'       => ['label' => 'All',       'icon' => 'fa-list'],
      'pending'   => ['label' => 'Pending',   'icon' => 'fa-clock'],
      'submitted' => ['label' => 'Submitted', 'icon' => 'fa-file-lines'],
      'marked'    => ['label' => 'Marked',    'icon' => 'fa-check-circle'],
    ];
    $filtered = $courseworks->filter(function($cw) use ($activeTab) {
      if ($activeTab === 'all') return true;
      $status = $cw->my_submission->status ?? 'pending';
      return $status === $activeTab;
    });
  @endphp
  <div class="flex gap-1 bg-white border border-slate-100 shadow-sm rounded-xl p-1">
    @foreach($tabs as $key => $tab)
    <a href="{{ route('student.coursework', ['tab' => $key]) }}"
      class="flex-1 flex items-center justify-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold transition-all duration-150
        {{ $activeTab === $key ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-700 hover:bg-slate-50' }}">
      <i class="fas {{ $tab['icon'] }} text-xs"></i>
      <span>{{ $tab['label'] }}</span>
    </a>
    @endforeach
  </div>

  <!-- Coursework List -->
  @if($filtered->isNotEmpty())
  <div class="space-y-4">
    @foreach($filtered as $cw)
    @php
      $submission = $cw->my_submission;
      $status     = $submission->status ?? 'pending';
      $isPastDue  = $cw->due_date && \Carbon\Carbon::parse($cw->due_date)->isPast();
      if ($isPastDue && $status === 'pending') $status = 'late';

      $typeConfig = [
        'coursework' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Coursework'],
        'assignment' => ['bg' => 'bg-violet-100',  'text' => 'text-violet-700',  'label' => 'Assignment'],
        'quiz'       => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'label' => 'Quiz'],
        'exam'       => ['bg' => 'bg-red-100',     'text' => 'text-red-700',     'label' => 'Exam'],
      ];
      $tc = $typeConfig[$cw->type] ?? $typeConfig['coursework'];

      $statusConfig = [
        'pending'   => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600',  'label' => 'Pending',   'icon' => 'fa-clock'],
        'submitted' => ['bg' => 'bg-sky-100',   'text' => 'text-sky-700',    'label' => 'Submitted', 'icon' => 'fa-file-check'],
        'marked'    => ['bg' => 'bg-emerald-100','text' => 'text-emerald-700','label' => 'Marked',   'icon' => 'fa-circle-check'],
        'late'      => ['bg' => 'bg-red-100',   'text' => 'text-red-700',    'label' => 'Late',      'icon' => 'fa-circle-exclamation'],
      ];
      $sc = $statusConfig[$status] ?? $statusConfig['pending'];
    @endphp

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover:shadow-md transition-shadow">
      <div class="flex items-start gap-4 flex-wrap">

        <!-- Left: Info -->
        <div class="flex-1 min-w-0">
          <div class="flex items-center flex-wrap gap-2 mb-2">
            <span class="badge {{ $tc['bg'] }} {{ $tc['text'] }}">{{ $tc['label'] }}</span>
            <span class="badge {{ $sc['bg'] }} {{ $sc['text'] }}">
              <i class="fas {{ $sc['icon'] }} mr-1 text-xs"></i> {{ $sc['label'] }}
            </span>
          </div>

          <h3 class="text-base font-bold text-slate-900 mb-1">{{ $cw->title }}</h3>

          <div class="flex flex-wrap items-center gap-4 text-xs text-slate-500">
            <span class="flex items-center gap-1">
              <i class="fas fa-book-open text-slate-400"></i>
              {{ $cw->courseUnit->name ?? 'N/A' }}
            </span>
            @if($cw->lecturer)
            <span class="flex items-center gap-1">
              <i class="fas fa-chalkboard-teacher text-slate-400"></i>
              {{ $cw->lecturer->name }}
            </span>
            @endif
            <span class="flex items-center gap-1 {{ $isPastDue ? 'text-red-500 font-semibold' : '' }}">
              <i class="fas fa-calendar {{ $isPastDue ? 'text-red-400' : 'text-slate-400' }}"></i>
              {{ $cw->due_date ? \Carbon\Carbon::parse($cw->due_date)->format('d M Y, H:i') : 'No deadline' }}
            </span>
            <span class="flex items-center gap-1">
              <i class="fas fa-star text-amber-400"></i>
              {{ $cw->max_marks }} marks
            </span>
          </div>

          @if($status === 'marked' && $submission)
          <div class="mt-3 p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
            <div class="flex items-center gap-3">
              <p class="text-sm font-bold text-emerald-700">
                Score: {{ $submission->marks_awarded }}/{{ $cw->max_marks }}
                <span class="text-xs font-normal ml-1">({{ number_format(($submission->marks_awarded / $cw->max_marks) * 100, 0) }}%)</span>
              </p>
            </div>
            @if($submission->feedback)
            <p class="text-xs text-slate-600 mt-1.5 italic">"{{ $submission->feedback }}"</p>
            @endif
          </div>
          @endif
        </div>

        <!-- Right: Action -->
        <div class="flex flex-col items-end gap-2 flex-shrink-0">
          @if($status === 'pending' || $status === 'late')
            <button onclick="openSubmitModal({{ $cw->id }}, '{{ addslashes($cw->title) }}')"
              class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors flex items-center gap-2">
              <i class="fas fa-upload"></i> Submit
            </button>
          @elseif($status === 'submitted')
            <button onclick="openViewModal('{{ addslashes($submission->submission_text ?? '') }}')"
              class="bg-sky-50 hover:bg-sky-100 text-sky-700 font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors flex items-center gap-2 border border-sky-200">
              <i class="fas fa-eye"></i> View Submission
            </button>
          @elseif($status === 'marked')
            <span class="inline-flex items-center gap-1.5 bg-emerald-600 text-white text-sm font-bold px-4 py-2.5 rounded-xl">
              <i class="fas fa-check"></i> {{ $submission->marks_awarded }}/{{ $cw->max_marks }}
            </span>
          @endif
        </div>

      </div>
    </div>
    @endforeach
  </div>

  @else
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-16 text-center">
    <div class="w-16 h-16 rounded-2xl bg-indigo-50 flex items-center justify-center mb-4 mx-auto">
      <i class="fas fa-clipboard-list text-indigo-400 text-2xl"></i>
    </div>
    <h3 class="text-base font-bold text-slate-700 mb-1">No Coursework Found</h3>
    <p class="text-sm text-slate-400 max-w-xs mx-auto">
      {{ $activeTab === 'all' ? 'You have no coursework assigned yet.' : "No {$tabs[$activeTab]['label']} coursework at this time." }}
    </p>
  </div>
  @endif

</div>

<!-- Submit Modal -->
<div id="submitModal" class="modal-overlay">
  <div class="modal-box max-w-md">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h3 class="text-lg font-bold text-slate-900">Submit Coursework</h3>
        <p id="submitModalTitle" class="text-xs text-slate-400 mt-0.5"></p>
      </div>
      <button onclick="closeModal('submitModal')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
        <i class="fas fa-times text-sm"></i>
      </button>
    </div>

    <form
      id="submitForm"
      method="POST"
      action="{{ route('student.submit', ['coursework' => '__CW_ID__']) }}"
      data-action-template="{{ route('student.submit', ['coursework' => '__CW_ID__']) }}"
      class="space-y-4">
      @csrf
      <input type="hidden" id="submitCourseworkId" name="coursework_id">

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">
          Your Submission <span class="text-red-500">*</span>
        </label>
        <textarea name="submission_text" id="submissionText" required rows="8"
          placeholder="Write your answer or paste your submission here..."
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 resize-none"></textarea>
      </div>

      <div class="flex gap-3 pt-2">
        <button type="button" onclick="closeModal('submitModal')"
          class="flex-1 border border-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
          Cancel
        </button>
        <button type="submit"
          class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
          <i class="fas fa-upload mr-1.5"></i> Submit
        </button>
      </div>
    </form>
  </div>
</div>

<!-- View Submission Modal -->
<div id="viewSubmissionModal" class="modal-overlay">
  <div class="modal-box max-w-md">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-bold text-slate-900">My Submission</h3>
      <button onclick="closeModal('viewSubmissionModal')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
        <i class="fas fa-times text-sm"></i>
      </button>
    </div>
    <div id="viewSubmissionText" class="bg-slate-50 rounded-xl p-4 text-sm text-slate-700 leading-relaxed min-h-24 whitespace-pre-wrap"></div>
    <div class="mt-4">
      <button onclick="closeModal('viewSubmissionModal')"
        class="w-full border border-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
        Close
      </button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
  function openSubmitModal(cwId, title) {
    const submitForm = document.getElementById('submitForm');
    submitForm.action = submitForm.dataset.actionTemplate.replace('__CW_ID__', cwId);
    document.getElementById('submitCourseworkId').value = cwId;
    document.getElementById('submitModalTitle').textContent = title;
    document.getElementById('submissionText').value = '';
    openModal('submitModal');
  }

  function openViewModal(text) {
    document.getElementById('viewSubmissionText').textContent = text || 'No submission text found.';
    openModal('viewSubmissionModal');
  }
</script>
@endpush
