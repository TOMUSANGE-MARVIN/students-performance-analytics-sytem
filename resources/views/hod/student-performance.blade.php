@extends('layouts.hod')
@section('title', 'Student Performance')

@section('content')
<div class="space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <h2 class="text-2xl font-bold text-slate-900">Student Performance</h2>
      <p class="text-slate-500 text-sm mt-1">{{ $student->name }} — {{ $student->enrollment_no }}</p>
    </div>
    <a href="{{ route('hod.students') }}"
      class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
      <i class="fas fa-arrow-left mr-1"></i> Back to Students
    </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">CGPA</p>
      <p class="text-2xl font-bold text-emerald-600">{{ number_format($cgpa, 2) }}</p>
      <p class="text-xs text-slate-400 mt-1">{{ $student->course?->name ?? 'N/A' }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Highest SGPA</p>
      <p class="text-2xl font-bold text-sky-600">{{ number_format((float)$highest, 2) }}</p>
      <p class="text-xs text-slate-400 mt-1">Best semester</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
      <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-1">Lowest SGPA</p>
      <p class="text-2xl font-bold text-amber-600">{{ number_format((float)$lowest, 2) }}</p>
      <p class="text-xs text-slate-400 mt-1">Lowest semester</p>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <div class="flex items-center justify-between mb-5">
      <div>
        <h3 class="text-base font-bold text-slate-900">SGPA Trend by Semester</h3>
        <p class="text-xs text-slate-400 mt-0.5">Performance across recorded semesters</p>
      </div>
      <span class="w-8 h-8 rounded-lg bg-sky-50 flex items-center justify-center">
        <i class="fas fa-chart-line text-sky-600 text-sm"></i>
      </span>
    </div>
    <div style="height: 300px; position: relative;">
      <canvas id="studentTrendChart"></canvas>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
      <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Semester Results</h3>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Semester</th>
            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">SGPA</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          @forelse($completed as $result)
            <tr>
              <td class="px-6 py-3 text-slate-700 font-medium">Semester {{ $result->semester }}</td>
              <td class="px-6 py-3 font-bold text-slate-700">{{ number_format((float)$result->sgpa, 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="2" class="px-6 py-6 text-center text-slate-400">No semester results recorded yet.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const labels = {!! json_encode($semesterLabels) !!};
  const data = {!! json_encode($sgpaData) !!};

  new Chart(document.getElementById('studentTrendChart'), {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: 'SGPA',
        data,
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
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#0f172a',
          titleFont: { family: 'Plus Jakarta Sans', weight: '600' },
          bodyFont: { family: 'Plus Jakarta Sans' },
          padding: 10,
          cornerRadius: 8,
        }
      },
      scales: {
        y: { beginAtZero: false, grid: { color: '#f1f5f9' } },
        x: { grid: { display: false } }
      }
    }
  });
</script>
@endpush

