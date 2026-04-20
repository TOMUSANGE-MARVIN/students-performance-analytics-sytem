@extends('layouts.lecturer')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

  <!-- Page Header -->
  <div>
    <h2 class="text-2xl font-bold text-slate-900">Welcome back, {{ auth()->user()->name ?? 'Lecturer' }}</h2>
    <p class="text-slate-500 text-sm mt-1">Here's a summary of your teaching activity</p>
  </div>

  <!-- KPI Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

    <!-- Course Units -->
    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-book-open text-emerald-600 text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Course Units</p>
        <p class="text-2xl font-bold text-slate-900">{{ $totalUnits }}</p>
      </div>
    </div>

    <!-- Students -->
    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-violet-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-users text-violet-600 text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Students</p>
        <p class="text-2xl font-bold text-slate-900">{{ $totalStudents }}</p>
      </div>
    </div>

    <!-- Total Submissions -->
    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-sky-50 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-file-lines text-sky-600 text-lg"></i>
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Total Submissions</p>
        <p class="text-2xl font-bold text-slate-900">{{ $totalSubmissions }}</p>
      </div>
    </div>

    <!-- Pending Marking -->
    <div class="stat-card bg-white rounded-2xl border border-slate-100 shadow-sm p-5 flex items-center gap-4">
      <div class="w-12 h-12 rounded-xl bg-amber-50 flex items-center justify-center flex-shrink-0 relative">
        <i class="fas fa-clock text-amber-500 text-lg"></i>
        @if($pendingMark > 0)
        <span class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 rounded-full text-white text-xs font-bold flex items-center justify-center">
          {{ $pendingMark > 9 ? '9+' : $pendingMark }}
        </span>
        @endif
      </div>
      <div>
        <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-0.5">Pending Marking</p>
        <p class="text-2xl font-bold {{ $pendingMark > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $pendingMark }}</p>
      </div>
    </div>

  </div>

  <!-- Performance Chart -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <div class="flex items-center justify-between mb-5">
      <div>
        <h3 class="text-base font-bold text-slate-900">Performance by Course Unit</h3>
        <p class="text-xs text-slate-400 mt-0.5">Average student marks per unit</p>
      </div>
      <span class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center">
        <i class="fas fa-chart-bar text-emerald-600 text-sm"></i>
      </span>
    </div>
    <div class="h-64">
      <canvas id="unitChart"></canvas>
    </div>
  </div>

  <!-- Recent Submissions -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
      <div>
        <h3 class="text-base font-bold text-slate-900">Recent Submissions Awaiting Marking</h3>
        <p class="text-xs text-slate-400 mt-0.5">Latest student submissions that need attention</p>
      </div>
      @if($recentSubmissions->isNotEmpty())
      <span class="badge bg-amber-100 text-amber-700">
        <i class="fas fa-clock mr-1"></i> {{ $recentSubmissions->count() }} pending
      </span>
      @endif
    </div>

    @if($recentSubmissions->isNotEmpty())
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Student</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Coursework</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Unit</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Submitted At</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Status</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Action</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          @foreach($recentSubmissions as $submission)
          <tr class="hover:bg-slate-50/60 transition-colors">
            <td class="px-6 py-4">
              <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center text-white font-bold text-xs flex-shrink-0">
                  {{ substr($submission->student->name ?? 'S', 0, 1) }}
                </div>
                <span class="text-sm font-medium text-slate-800">{{ $submission->student->name ?? 'Unknown' }}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-slate-600">{{ $submission->coursework->title ?? 'N/A' }}</td>
            <td class="px-6 py-4">
              <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                {{ $submission->coursework->courseUnit->code ?? 'N/A' }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm text-slate-500">
              {{ $submission->submitted_at ? \Carbon\Carbon::parse($submission->submitted_at)->format('d M Y, H:i') : 'N/A' }}
            </td>
            <td class="px-6 py-4">
              @php $status = $submission->status ?? 'submitted'; @endphp
              @if($status === 'marked')
                <span class="badge bg-emerald-100 text-emerald-700">Marked</span>
              @elseif($status === 'late')
                <span class="badge bg-red-100 text-red-700">Late</span>
              @else
                <span class="badge bg-sky-100 text-sky-700">Submitted</span>
              @endif
            </td>
            <td class="px-6 py-4">
              <a href="{{ route('lecturer.coursework.submissions', $submission->coursework_id ?? 0) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg transition-colors">
                <i class="fas fa-pen"></i> Mark
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
    <div class="flex flex-col items-center justify-center py-16 text-center">
      <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center mb-3">
        <i class="fas fa-circle-check text-emerald-500 text-2xl"></i>
      </div>
      <h3 class="text-sm font-bold text-slate-700 mb-1">All Caught Up!</h3>
      <p class="text-xs text-slate-400">No submissions awaiting marking at this time.</p>
    </div>
    @endif
  </div>

</div>
@endsection

@push('scripts')
<script>
  const unitLabels = {!! json_encode($unitPerformance->pluck('label')) !!};
  const unitData   = {!! json_encode($unitPerformance->pluck('avg')) !!};

  new Chart(document.getElementById('unitChart'), {
    type: 'bar',
    data: {
      labels: unitLabels,
      datasets: [{
        label: 'Avg Marks',
        data: unitData,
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
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#0f172a',
          titleFont: { family: 'Plus Jakarta Sans', weight: '600' },
          bodyFont: { family: 'Plus Jakarta Sans' },
          padding: 10, cornerRadius: 8,
        }
      },
      scales: {
        y: {
          beginAtZero: true, max: 100,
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
</script>
@endpush
