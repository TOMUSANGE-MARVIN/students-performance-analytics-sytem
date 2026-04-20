@extends('layouts.student')
@section('title', 'Performance')

@section('content')
<div class="space-y-6">
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <h2 class="text-2xl font-bold text-slate-900">My Performance</h2>
    <p class="text-slate-500 text-sm mt-1">
      Semester-by-semester SGPA and running CGPA for {{ $student->name }} ({{ $student->enrollment_no }})
    </p>
  </div>

  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <div class="flex items-center justify-between mb-5">
      <div>
        <h3 class="text-base font-bold text-slate-900">CGPA Progress by Semester</h3>
        <p class="text-xs text-slate-400 mt-0.5">Running cumulative GPA after each completed semester</p>
      </div>
      <span class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
        <i class="fas fa-chart-line text-indigo-600 text-sm"></i>
      </span>
    </div>
    <div style="height: 300px; position: relative;">
      <canvas id="cgpaProgressChart"></canvas>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
      <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Semester Performance</h3>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Semester</th>
            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">SGPA</th>
            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">CGPA</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          @forelse($performanceRows as $row)
            <tr class="hover:bg-slate-50/60 transition-colors">
              <td class="px-6 py-3 text-slate-700 font-semibold">Semester {{ $row['semester'] }}</td>
              <td class="px-6 py-3 text-slate-700">{{ number_format($row['sgpa'], 2) }}</td>
              <td class="px-6 py-3 font-bold text-indigo-700">{{ number_format($row['cgpa'], 2) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="px-6 py-6 text-center text-slate-400">
                No semester results available yet.
              </td>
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
  const semesterLabels = {!! json_encode($semesterLabels) !!};
  const sgpaSeries = {!! json_encode($sgpaSeries) !!};
  const cgpaSeries = {!! json_encode($cgpaSeries) !!};

  new Chart(document.getElementById('cgpaProgressChart'), {
    type: 'line',
    data: {
      labels: semesterLabels,
      datasets: [
        {
          label: 'CGPA',
          data: cgpaSeries,
          borderColor: '#4f46e5',
          backgroundColor: 'rgba(79,70,229,0.08)',
          borderWidth: 2.5,
          pointBackgroundColor: '#4f46e5',
          pointRadius: 4,
          pointHoverRadius: 6,
          fill: true,
          tension: 0.35,
        },
        {
          label: 'SGPA',
          data: sgpaSeries,
          borderColor: '#0ea5e9',
          backgroundColor: 'rgba(14,165,233,0)',
          borderWidth: 2,
          pointBackgroundColor: '#0ea5e9',
          pointRadius: 3,
          pointHoverRadius: 5,
          borderDash: [5, 4],
          fill: false,
          tension: 0.3,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        tooltip: {
          backgroundColor: '#0f172a',
          titleFont: { family: 'Plus Jakarta Sans', weight: '600' },
          bodyFont: { family: 'Plus Jakarta Sans' },
          padding: 10,
          cornerRadius: 8,
        }
      },
      scales: {
        y: {
          beginAtZero: false,
          grid: { color: '#f1f5f9' },
          ticks: { color: '#94a3b8' }
        },
        x: {
          grid: { display: false },
          ticks: { color: '#94a3b8' }
        }
      }
    }
  });
</script>
@endpush

