@extends('layouts.student')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

  <!-- Welcome Header -->
  <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 rounded-2xl p-6 text-white">
    <div class="flex items-start justify-between flex-wrap gap-4">
      <div>
        <h2 class="text-2xl font-bold">Welcome back, {{ $student->name }}!</h2>
        <p class="text-indigo-200 text-sm mt-1">Here's your academic performance overview</p>
        <div class="flex flex-wrap items-center gap-2 mt-3">
          <span class="inline-flex items-center gap-1.5 bg-white/10 text-white border border-white/20 text-xs font-semibold px-3 py-1.5 rounded-lg">
            <i class="fas fa-id-card text-xs"></i> {{ $student->enrollment_no }}
          </span>
          <span class="inline-flex items-center gap-1.5 bg-white/10 text-white border border-white/20 text-xs font-semibold px-3 py-1.5 rounded-lg">
            <i class="fas fa-graduation-cap text-xs"></i> {{ $student->course->name ?? 'N/A' }}
          </span>
          <span class="inline-flex items-center gap-1.5 bg-white/10 text-white border border-white/20 text-xs font-semibold px-3 py-1.5 rounded-lg">
            <i class="fas fa-calendar text-xs"></i> Semester {{ $student->current_semester ?? 'N/A' }}
          </span>
        </div>
      </div>
      <div class="w-16 h-16 rounded-2xl bg-white/15 flex items-center justify-center">
        <i class="fas fa-user-graduate text-white text-3xl"></i>
      </div>
    </div>
  </div>

  <!-- KPI Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

    <!-- CGPA -->
    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center flex-shrink-0 shadow-sm">
        <i class="fas fa-chart-line text-white text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">CGPA</p>
        <p class="text-2xl font-bold {{ $cgpa >= 3.5 ? 'text-emerald-600' : ($cgpa >= 2.5 ? 'text-indigo-600' : ($cgpa >= 1.5 ? 'text-amber-500' : 'text-red-500')) }}">
          {{ number_format($cgpa, 2) }}
        </p>
      </div>
    </div>

    <!-- Pending Submissions -->
    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-rose-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-hourglass-half text-rose-500 text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Pending Submissions</p>
        <p class="text-2xl font-bold {{ $pendingSubmissions > 0 ? 'text-rose-600' : 'text-slate-700' }}">
          {{ $pendingSubmissions }}
        </p>
      </div>
    </div>

  </div>

  <!-- Charts Row 1 -->
  <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

    <!-- SGPA Bar Chart -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">SGPA per Semester</h3>
          <p class="text-xs text-slate-400 mt-0.5">Your semester grade point average</p>
        </div>
        <span class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
          <i class="fas fa-chart-bar text-indigo-600 text-sm"></i>
        </span>
      </div>
      <div class="h-64">
        <canvas id="sgpaBarChart"></canvas>
      </div>
    </div>

    <!-- Performance Trend Line Chart -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">Performance Trend</h3>
          <p class="text-xs text-slate-400 mt-0.5">Your academic trajectory over time</p>
        </div>
        <span class="w-8 h-8 rounded-lg bg-sky-50 flex items-center justify-center">
          <i class="fas fa-chart-line text-sky-600 text-sm"></i>
        </span>
      </div>
      <div class="h-64">
        <canvas id="trendLineChart"></canvas>
      </div>
    </div>

  </div>

  <!-- Charts Row 2 -->
  <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

    <!-- Grade Distribution Doughnut -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
      <div class="flex items-center justify-between mb-5">
        <div>
          <h3 class="text-base font-bold text-slate-900">Grade Distribution</h3>
          <p class="text-xs text-slate-400 mt-0.5">Breakdown of your grades across all units</p>
        </div>
        <span class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
          <i class="fas fa-chart-pie text-emerald-600 text-sm"></i>
        </span>
      </div>
      <div class="h-64 flex items-center justify-center">
        <canvas id="gradeDistChart" style="max-height: 240px;"></canvas>
      </div>
    </div>

  </div>

  <!-- Profile Info Card -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <div class="flex items-center gap-3 mb-5">
      <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
        <i class="fas fa-id-card text-indigo-600 text-sm"></i>
      </div>
      <h3 class="text-base font-bold text-slate-900">Student Profile</h3>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Full Name</p>
        <p class="text-sm font-semibold text-slate-800">{{ $student->name }}</p>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Enrollment No</p>
        <p class="text-sm font-mono font-semibold text-slate-800">{{ $student->enrollment_no }}</p>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Course</p>
        <p class="text-sm font-semibold text-slate-800">{{ $student->course->name ?? 'N/A' }}</p>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Current Year</p>
        <p class="text-sm font-semibold text-slate-800">Year {{ $student->current_year ?? 'N/A' }}</p>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Current Semester</p>
        <p class="text-sm font-semibold text-slate-800">Semester {{ $student->current_semester ?? 'N/A' }}</p>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Department</p>
        <p class="text-sm font-semibold text-slate-800">{{ $student->course->department->name ?? 'N/A' }}</p>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
  const semesterLabels  = {!! json_encode($semesterLabels) !!};
  const sgpaData        = {!! json_encode($sgpaData) !!};
  const gradeLabels     = {!! json_encode(array_keys($gradeDistribution->toArray())) !!};
  const gradeValues     = {!! json_encode(array_values($gradeDistribution->toArray())) !!};

  const tooltipDefaults = {
    backgroundColor: '#0f172a',
    titleFont: { family: 'Plus Jakarta Sans', weight: '600' },
    bodyFont: { family: 'Plus Jakarta Sans' },
    padding: 10, cornerRadius: 8,
  };

  // SGPA Bar Chart (indigo)
  new Chart(document.getElementById('sgpaBarChart'), {
    type: 'bar',
    data: {
      labels: semesterLabels,
      datasets: [{
        label: 'SGPA',
        data: sgpaData,
        backgroundColor: 'rgba(79,70,229,0.15)',
        borderColor: '#4f46e5',
        borderWidth: 2,
        borderRadius: 6,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: tooltipDefaults },
      scales: {
        y: {
          beginAtZero: true, max: 4,
          grid: { color: '#f1f5f9' },
          ticks: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#94a3b8' }
        },
        x: {
          grid: { display: false },
          ticks: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#94a3b8' }
        }
      }
    }
  });

  // Performance Trend Line Chart
  new Chart(document.getElementById('trendLineChart'), {
    type: 'line',
    data: {
      labels: semesterLabels,
      datasets: [{
        label: 'SGPA',
        data: sgpaData,
        borderColor: '#0ea5e9',
        backgroundColor: 'rgba(14,165,233,0.08)',
        borderWidth: 2.5,
        pointBackgroundColor: '#0ea5e9',
        pointRadius: 5,
        pointHoverRadius: 7,
        fill: true,
        tension: 0.4,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: tooltipDefaults },
      scales: {
        y: {
          beginAtZero: false,
          grid: { color: '#f1f5f9' },
          ticks: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#94a3b8' }
        },
        x: {
          grid: { display: false },
          ticks: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#94a3b8' }
        }
      }
    }
  });

  // Grade Distribution Doughnut
  new Chart(document.getElementById('gradeDistChart'), {
    type: 'doughnut',
    data: {
      labels: gradeLabels,
      datasets: [{
        data: gradeValues,
        backgroundColor: ['#16a34a','#0ea5e9','#f59e0b','#f97316','#ef4444'],
        borderColor: '#ffffff',
        borderWidth: 3,
        hoverOffset: 6,
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false, cutout: '65%',
      plugins: {
        legend: {
          display: true, position: 'bottom',
          labels: { font: { family: 'Plus Jakarta Sans', size: 11 }, padding: 12, usePointStyle: true }
        },
        tooltip: tooltipDefaults,
      }
    }
  });

</script>
@endpush
