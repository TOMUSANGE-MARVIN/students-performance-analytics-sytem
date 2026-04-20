@extends('layouts.student')
@section('title', 'My Projects')

@section('content')
<div class="space-y-6">

  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-900">My Projects</h2>
      <p class="text-slate-500 text-sm mt-1">Manage your academic projects and submissions</p>
    </div>
    <button onclick="openModal('addProjectModal')"
      class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors flex items-center gap-2">
      <i class="fas fa-plus"></i> Submit New Project
    </button>
  </div>

  <!-- Project Cards -->
  @if($projects->isNotEmpty())
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @foreach($projects as $project)
    @php
      $typeConfig = [
        'final_year' => ['bg' => 'bg-violet-100', 'text' => 'text-violet-700', 'icon' => 'fa-scroll',     'label' => 'Final Year'],
        'research'   => ['bg' => 'bg-emerald-100','text' => 'text-emerald-700','icon' => 'fa-microscope', 'label' => 'Research'],
        'coursework' => ['bg' => 'bg-sky-100',    'text' => 'text-sky-700',    'icon' => 'fa-book',       'label' => 'Coursework'],
      ];
      $tc = $typeConfig[$project->type] ?? $typeConfig['coursework'];

      $statusConfig = [
        'proposed'    => ['bg' => 'bg-slate-100', 'text' => 'text-slate-600',   'label' => 'Proposed',    'icon' => 'fa-file-circle-plus'],
        'approved'    => ['bg' => 'bg-emerald-100','text' => 'text-emerald-700', 'label' => 'Approved',    'icon' => 'fa-circle-check'],
        'in_progress' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700',   'label' => 'In Progress', 'icon' => 'fa-spinner'],
        'submitted'   => ['bg' => 'bg-sky-100',   'text' => 'text-sky-700',     'label' => 'Submitted',   'icon' => 'fa-file-arrow-up'],
        'completed'   => ['bg' => 'bg-violet-100','text' => 'text-violet-700',  'label' => 'Completed',   'icon' => 'fa-trophy'],
      ];
      $sc = $statusConfig[$project->status] ?? $statusConfig['proposed'];
    @endphp

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex flex-col gap-4 hover:shadow-md transition-shadow">

      <!-- Badges -->
      <div class="flex items-center justify-between">
        <span class="badge {{ $tc['bg'] }} {{ $tc['text'] }}">
          <i class="fas {{ $tc['icon'] }} mr-1 text-xs"></i> {{ $tc['label'] }}
        </span>
        <span class="badge {{ $sc['bg'] }} {{ $sc['text'] }}">
          <i class="fas {{ $sc['icon'] }} mr-1 text-xs"></i> {{ $sc['label'] }}
        </span>
      </div>

      <!-- Title + Description -->
      <div>
        <h3 class="text-base font-bold text-slate-900 mb-1">{{ $project->title }}</h3>
        @if($project->description)
        <p class="text-xs text-slate-500 leading-relaxed line-clamp-2">{{ $project->description }}</p>
        @endif
      </div>

      <!-- Meta -->
      <div class="space-y-1.5 text-xs text-slate-500">
        @if($project->supervisor)
        <p class="flex items-center gap-2">
          <i class="fas fa-user-tie w-3.5 text-slate-400 text-center"></i>
          <span>Supervisor: <span class="font-semibold text-slate-700">{{ $project->supervisor->name }}</span></span>
        </p>
        @endif
        @if($project->academic_year)
        <p class="flex items-center gap-2">
          <i class="fas fa-calendar-alt w-3.5 text-slate-400 text-center"></i>
          <span>{{ $project->academic_year }}</span>
        </p>
        @endif
      </div>

      <!-- Completed: Marks & Feedback -->
      @if($project->status === 'completed')
      <div class="p-3 bg-violet-50 border border-violet-200 rounded-xl">
        @if($project->marks !== null)
        <p class="text-sm font-bold text-violet-700 mb-1">
          <i class="fas fa-trophy text-amber-500 mr-1"></i>
          Final Score: {{ $project->marks }}
        </p>
        @endif
        @if($project->feedback)
        <p class="text-xs text-slate-600 italic">"{{ $project->feedback }}"</p>
        @endif
      </div>
      @endif

    </div>
    @endforeach
  </div>

  @else
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-16 text-center">
    <div class="w-16 h-16 rounded-2xl bg-indigo-50 flex items-center justify-center mb-4 mx-auto">
      <i class="fas fa-folder-open text-indigo-400 text-2xl"></i>
    </div>
    <h3 class="text-base font-bold text-slate-700 mb-1">No Projects Yet</h3>
    <p class="text-sm text-slate-400 max-w-xs mx-auto mb-5">Submit your first academic project to get started.</p>
    <button onclick="openModal('addProjectModal')"
      class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition-colors inline-flex items-center gap-2">
      <i class="fas fa-plus"></i> Submit New Project
    </button>
  </div>
  @endif

</div>

<!-- Add Project Modal -->
<div id="addProjectModal" class="modal-overlay">
  <div class="modal-box">
    <div class="flex items-center justify-between mb-6">
      <div>
        <h3 class="text-lg font-bold text-slate-900">Submit New Project</h3>
        <p class="text-xs text-slate-400 mt-0.5">Fill in your project details</p>
      </div>
      <button onclick="closeModal('addProjectModal')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 transition-colors">
        <i class="fas fa-times text-sm"></i>
      </button>
    </div>

    <form method="POST" action="{{ route('student.projects.store') }}" class="space-y-4">
      @csrf

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Project Title <span class="text-red-500">*</span></label>
        <input type="text" name="title" required placeholder="Enter your project title"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Project Type <span class="text-red-500">*</span></label>
          <select name="type" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
            <option value="">Select Type</option>
            <option value="final_year">Final Year Project</option>
            <option value="research">Research Project</option>
            <option value="coursework">Coursework Project</option>
          </select>
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-600 mb-1.5">Supervisor</label>
          <select name="supervisor_id"
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
            <option value="">Select Supervisor</option>
            @foreach($supervisors as $supervisor)
              <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Description</label>
        <textarea name="description" rows="4" placeholder="Brief overview of your project..."
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 resize-none"></textarea>
      </div>

      <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Academic Year <span class="text-red-500">*</span></label>
        <input type="text" name="academic_year" required placeholder="e.g. 2024/2025"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
      </div>

      <div class="flex gap-3 pt-2">
        <button type="button" onclick="closeModal('addProjectModal')"
          class="flex-1 border border-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm hover:bg-slate-50 transition-colors">
          Cancel
        </button>
        <button type="submit"
          class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors">
          <i class="fas fa-paper-plane mr-1.5"></i> Submit Project
        </button>
      </div>
    </form>
  </div>
</div>

@endsection
