@extends('layouts.hod')
@section('title', 'HOD Dashboard')

@section('content')
<div class="space-y-6">

  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <h2 class="text-2xl font-bold text-slate-900">Department Dashboard</h2>
      <p class="text-slate-500 text-sm mt-1">{{ $dept->name }} — Course Analytics</p>
    </div>
    <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold px-3 py-1.5 rounded-xl">
      <i class="fas fa-building-columns"></i> {{ $dept->code }}
    </span>
  </div>

  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
    <form method="GET" action="{{ route('hod.dashboard') }}" class="flex flex-wrap items-end gap-3">
      <div class="min-w-[280px] flex-1">
        <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course Filter</label>
        <select name="course_id"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          <option value="">All Courses in Department</option>
          @foreach($courses as $course)
            <option value="{{ $course->id }}" {{ $selectedCourseId == $course->id ? 'selected' : '' }}>
              {{ $course->name }} ({{ $course->code }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="flex gap-2">
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
          Apply
        </button>
        @if($selectedCourseId)
          <a href="{{ route('hod.dashboard') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
            Clear
          </a>
        @endif
      </div>
    </form>
    <p class="text-xs text-slate-400 mt-3">
      Scope:
      <span class="font-semibold text-slate-600">
        {{ $selectedCourse ? $selectedCourse->name . ' (' . $selectedCourse->code . ')' : 'All department courses' }}
      </span>
    </p>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-user-graduate text-emerald-600 text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Total Students</p>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($totalStudents) }}</p>
      </div>
    </div>

    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-violet-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-chalkboard-teacher text-violet-600 text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Active Lecturers</p>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($totalLecturers) }}</p>
      </div>
    </div>

    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-sky-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-book-open text-sky-600 text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Course Units</p>
        <p class="text-2xl font-bold text-slate-900">{{ number_format($totalCourseUnits) }}</p>
      </div>
    </div>

    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-layer-group text-amber-600 text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Courses in Scope</p>
        <p class="text-2xl font-bold text-slate-900">{{ $selectedCourse ? '1' : $courses->count() }}</p>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">Lecturer Performance</h3>
          <p class="text-xs text-slate-400 mt-0.5">Average marks by lecturer</p>
        </div>
        <span class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
          <i class="fas fa-chart-bar text-emerald-600 text-sm"></i>
        </span>
      </div>
      <div style="height: 280px; position: relative;">
        <canvas id="lecturerChart"></canvas>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">SGPA Trend by Semester</h3>
          <p class="text-xs text-slate-400 mt-0.5">Average SGPA across semesters</p>
        </div>
        <span class="w-8 h-8 rounded-lg bg-sky-50 flex items-center justify-center">
          <i class="fas fa-chart-line text-sky-600 text-sm"></i>
        </span>
      </div>
      <div style="height: 280px; position: relative;">
        <canvas id="semesterChart"></canvas>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">Grade Distribution</h3>
          <p class="text-xs text-slate-400 mt-0.5">CGPA classification breakdown</p>
        </div>
        <span class="w-8 h-8 rounded-lg bg-violet-50 flex items-center justify-center">
          <i class="fas fa-chart-pie text-violet-600 text-sm"></i>
        </span>
      </div>
      <div style="height: 280px; position: relative;">
        <canvas id="gradeChart"></canvas>
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">Top Performing Lecturers</h3>
          <p class="text-xs text-slate-400 mt-0.5">Ranked in the selected scope</p>
        </div>
        <span class="w-8 h-8 rounded-lg bg-amber-50 flex items-center justify-center">
          <i class="fas fa-trophy text-amber-500 text-sm"></i>
        </span>
      </div>
      <div class="space-y-3">
        @forelse($lecturerPerformance->take(5) as $index => $lecturer)
          <div class="flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold flex-shrink-0
              {{ $index === 0 ? 'bg-amber-100 text-amber-700' : ($index === 1 ? 'bg-slate-100 text-slate-600' : ($index === 2 ? 'bg-orange-100 text-orange-700' : 'bg-slate-50 text-slate-500')) }}">
              {{ $index + 1 }}
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold text-slate-800 truncate">{{ $lecturer['name'] }}</p>
              <p class="text-xs text-slate-400">{{ $lecturer['units'] }} unit(s) • {{ $lecturer['students'] }} students</p>
            </div>
            <div class="text-right flex-shrink-0">
              <p class="text-sm font-bold {{ $lecturer['avg_marks'] >= 70 ? 'text-emerald-600' : ($lecturer['avg_marks'] >= 50 ? 'text-amber-500' : 'text-red-500') }}">
                {{ number_format($lecturer['avg_marks'], 1) }}
              </p>
              <p class="text-xs text-slate-400">avg</p>
            </div>
          </div>
        @empty
          <div class="text-center py-8 text-slate-400">
            <i class="fas fa-users text-3xl mb-2 opacity-40"></i>
            <p class="text-sm">No lecturer data available</p>
          </div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const lecturerLabels = {!! json_encode($lecturerPerformance->pluck('name')->values()) !!};
  const lecturerData = {!! json_encode($lecturerPerformance->pluck('avg_marks')->values()) !!};
  const semesterLabels = {!! json_encode($semesterPerformance->map(fn($row) => 'Sem ' . $row->semester)->values()) !!};
  const semesterData = {!! json_encode($semesterPerformance->pluck('avg_sgpa')->map(fn($v) => round((float)$v, 2))->values()) !!};
  const gradeLabels = {!! json_encode($cgpaRanges->pluck('grade_class')->values()) !!};
  const gradeData = {!! json_encode($cgpaRanges->pluck('total')->values()) !!};

  const tooltipDefaults = {
    backgroundColor: '#0f172a',
    titleFont: { family: 'Plus Jakarta Sans', weight: '600' },
    bodyFont: { family: 'Plus Jakarta Sans' },
    padding: 10,
    cornerRadius: 8,
  };

  new Chart(document.getElementById('lecturerChart'), {
    type: 'bar',
    data: {
      labels: lecturerLabels,
      datasets: [{
        label: 'Avg Marks',
        data: lecturerData,
        backgroundColor: 'rgba(22,163,74,0.15)',
        borderColor: '#16a34a',
        borderWidth: 2,
        borderRadius: 6,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: tooltipDefaults },
      scales: {
        y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' } },
        x: { grid: { display: false } }
      }
    }
  });

  new Chart(document.getElementById('semesterChart'), {
    type: 'line',
    data: {
      labels: semesterLabels,
      datasets: [{
        label: 'Avg SGPA',
        data: semesterData,
        borderColor: '#0ea5e9',
        backgroundColor: 'rgba(14,165,233,0.08)',
        borderWidth: 2.5,
        pointBackgroundColor: '#0ea5e9',
        pointRadius: 4,
        pointHoverRadius: 6,
        fill: true,
        tension: 0.4,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: tooltipDefaults },
      scales: {
        y: { beginAtZero: false, grid: { color: '#f1f5f9' } },
        x: { grid: { display: false } }
      }
    }
  });

  new Chart(document.getElementById('gradeChart'), {
    type: 'doughnut',
    data: {
      labels: gradeLabels,
      datasets: [{
        data: gradeData,
        backgroundColor: ['#16a34a', '#0ea5e9', '#f59e0b', '#f97316', '#ef4444', '#8b5cf6'],
        borderColor: '#ffffff',
        borderWidth: 3,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: '65%',
      plugins: {
        legend: {
          display: true,
          position: 'bottom',
          labels: { font: { family: 'Plus Jakarta Sans', size: 11 }, padding: 12, usePointStyle: true }
        },
        tooltip: tooltipDefaults,
      }
    }
  });
</script>
@endpush

