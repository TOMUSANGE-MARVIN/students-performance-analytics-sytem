@extends('layouts.app')

@section('content')

{{-- ── Page Header ── --}}
<div class="flex items-center justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
        <p class="text-slate-400 text-sm mt-0.5">Welcome back, here's what's happening today.</p>
    </div>
    <span class="text-xs font-semibold bg-slate-100 text-slate-500 px-3 py-1.5 rounded-full">
        <i class="far fa-calendar mr-1.5"></i>{{ now()->format('l, d M Y') }}
    </span>
</div>

{{-- ── KPI Cards ── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Total Students</p>
                <p class="text-4xl font-extrabold text-slate-900 mt-2 leading-none">{{ $totalStudents }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center flex-shrink-0 shadow-lg shadow-emerald-200">
                <i class="fas fa-user-graduate text-white text-lg"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-slate-50">
            <a href="{{ route('admin.students') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 flex items-center gap-1">
                View all students <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 stat-card">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400">Avg. CGPA</p>
                <p class="text-4xl font-extrabold text-slate-900 mt-2 leading-none">{{ $avgCgpa ? number_format($avgCgpa, 2) : 'N/A' }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-400 to-purple-600 flex items-center justify-center flex-shrink-0 shadow-lg shadow-violet-200">
                <i class="fas fa-chart-line text-white text-lg"></i>
            </div>
        </div>
        <div class="mt-4 pt-4 border-t border-slate-50">
            <a href="{{ route('admin.results') }}" class="text-xs font-semibold text-violet-600 hover:text-violet-700 flex items-center gap-1">
                View results <i class="fas fa-arrow-right text-[10px]"></i>
            </a>
        </div>
    </div>


</div>

{{-- ── Charts Row 1: Department + Semester ── --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-5">Students by Department</p>
        <div class="relative" style="height: 280px;"><canvas id="deptChart"></canvas></div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-5">Students by Semester</p>
        <div class="relative" style="height: 280px;"><canvas id="semesterChart"></canvas></div>
    </div>
</div>

{{-- ── Charts Row 2: Gender + CGPA ── --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-5">Gender Distribution</p>
        <div class="relative" style="height: 280px;"><canvas id="genderChart"></canvas></div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-5">CGPA Distribution</p>
        <div class="relative" style="height: 280px;"><canvas id="cgpaChart"></canvas></div>
    </div>
</div>

{{-- ── Charts Row 3: SGPA Trend ── --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-5">Avg. SGPA by Semester</p>
        <div class="relative" style="height: 280px;"><canvas id="sgpaChart"></canvas></div>
    </div>
</div>

{{-- ── Quick Links ── --}}
<div class="mb-8">
    <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Quick Actions</p>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

        <a href="{{ route('admin.students') }}"
            class="group bg-white border border-slate-100 rounded-2xl p-5 shadow-sm hover:shadow-md hover:border-emerald-200 transition-all flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center flex-shrink-0 shadow-md shadow-emerald-100 group-hover:scale-105 transition-transform">
                <i class="fas fa-users text-white"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 text-sm">Manage Students</p>
                <p class="text-xs text-slate-400 mt-0.5">Add, edit or remove students</p>
            </div>
            <i class="fas fa-chevron-right text-slate-300 text-xs group-hover:text-emerald-500 group-hover:translate-x-0.5 transition-all"></i>
        </a>

        <a href="{{ route('admin.results') }}"
            class="group bg-white border border-slate-100 rounded-2xl p-5 shadow-sm hover:shadow-md hover:border-violet-200 transition-all flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-violet-400 to-purple-600 flex items-center justify-center flex-shrink-0 shadow-md shadow-violet-100 group-hover:scale-105 transition-transform">
                <i class="fas fa-chart-bar text-white"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 text-sm">Semester Results</p>
                <p class="text-xs text-slate-400 mt-0.5">Track and manage results</p>
            </div>
            <i class="fas fa-chevron-right text-slate-300 text-xs group-hover:text-violet-500 group-hover:translate-x-0.5 transition-all"></i>
        </a>

        <a href="{{ route('admin.report') }}"
            class="group bg-white border border-slate-100 rounded-2xl p-5 shadow-sm hover:shadow-md hover:border-rose-200 transition-all flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-rose-400 to-pink-600 flex items-center justify-center flex-shrink-0 shadow-md shadow-rose-100 group-hover:scale-105 transition-transform">
                <i class="fas fa-file-pdf text-white"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 text-sm">Download Reports</p>
                <p class="text-xs text-slate-400 mt-0.5">Generate detailed PDF reports</p>
            </div>
            <i class="fas fa-chevron-right text-slate-300 text-xs group-hover:text-rose-500 group-hover:translate-x-0.5 transition-all"></i>
        </a>

        <a href="{{ route('admin.export') }}"
            class="group bg-white border border-slate-100 rounded-2xl p-5 shadow-sm hover:shadow-md hover:border-teal-200 transition-all flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-teal-400 to-cyan-600 flex items-center justify-center flex-shrink-0 shadow-md shadow-teal-100 group-hover:scale-105 transition-transform">
                <i class="fas fa-file-arrow-down text-white"></i>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-slate-800 text-sm">Import / Export</p>
                <p class="text-xs text-slate-400 mt-0.5">CSV tools for student records</p>
            </div>
            <i class="fas fa-chevron-right text-slate-300 text-xs group-hover:text-teal-500 group-hover:translate-x-0.5 transition-all"></i>
        </a>

    </div>
</div>

{{-- ── Pending Follow-Ups Table ── --}}
{{-- ── Chart.js ── --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
    const colors = {
        emerald: { bg: 'rgba(16, 185, 129, 0.7)', border: '#10b981' },
        violet:  { bg: 'rgba(139, 92, 246, 0.7)', border: '#8b5cf6' },
        sky:     { bg: 'rgba(14, 165, 233, 0.7)', border: '#0ea5e9' },
        amber:   { bg: 'rgba(245, 158, 11, 0.7)', border: '#f59e0b' },
        rose:    { bg: 'rgba(244, 63, 94, 0.7)', border: '#f43f5e' },
        teal:    { bg: 'rgba(20, 184, 166, 0.7)', border: '#14b8a6' },
        indigo:  { bg: 'rgba(99, 102, 241, 0.7)', border: '#6366f1' },
        orange:  { bg: 'rgba(249, 115, 22, 0.7)', border: '#f97316' },
    };
    const palette = [colors.emerald, colors.violet, colors.sky, colors.amber, colors.rose, colors.teal, colors.indigo, colors.orange];
    const paletteBg = palette.map(c => c.bg);
    const paletteBorder = palette.map(c => c.border);

    const chartDefaults = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { font: { family: "'Plus Jakarta Sans', sans-serif", size: 12 }, padding: 16, usePointStyle: true, pointStyleWidth: 10 } }
        }
    };

    // 1. Department Doughnut
    new Chart(document.getElementById('deptChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($studentsByDepartment->pluck('department')) !!},
            datasets: [{ data: {!! json_encode($studentsByDepartment->pluck('total')) !!}, backgroundColor: paletteBg, borderColor: paletteBorder, borderWidth: 2, hoverOffset: 8 }]
        },
        options: { ...chartDefaults, cutout: '60%', plugins: { ...chartDefaults.plugins, legend: { ...chartDefaults.plugins.legend, position: 'right' } } }
    });

    // 2. Semester Bar
    new Chart(document.getElementById('semesterChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($studentsBySemester->pluck('current_semester')->map(fn($s) => 'Sem ' . $s)) !!},
            datasets: [{ label: 'Students', data: {!! json_encode($studentsBySemester->pluck('total')) !!}, backgroundColor: 'rgba(16, 185, 129, 0.6)', borderColor: '#10b981', borderWidth: 2, borderRadius: 8, borderSkipped: false }]
        },
        options: { ...chartDefaults, plugins: { ...chartDefaults.plugins, legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } }, x: { grid: { display: false }, ticks: { font: { size: 11 } } } } }
    });

    // 3. Gender Doughnut
    new Chart(document.getElementById('genderChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($genderDistribution->pluck('gender')) !!},
            datasets: [{ data: {!! json_encode($genderDistribution->pluck('total')) !!}, backgroundColor: [colors.sky.bg, colors.rose.bg, colors.amber.bg], borderColor: [colors.sky.border, colors.rose.border, colors.amber.border], borderWidth: 2, hoverOffset: 8 }]
        },
        options: { ...chartDefaults, cutout: '60%', plugins: { ...chartDefaults.plugins, legend: { ...chartDefaults.plugins.legend, position: 'right' } } }
    });

    // 4. CGPA Distribution Bar
    const cgpaOrder = ['Below 5', '5-6', '6-7', '7-8', '8-9', '9-10'];
    const cgpaData = {!! json_encode($cgpaDistribution->pluck('total', 'cgpa_range')) !!};
    new Chart(document.getElementById('cgpaChart'), {
        type: 'bar',
        data: {
            labels: cgpaOrder,
            datasets: [{ label: 'Students', data: cgpaOrder.map(r => cgpaData[r] || 0), backgroundColor: ['#fca5a5','#fdba74','#fcd34d','#86efac','#6ee7b7','#34d399'], borderColor: ['#f87171','#fb923c','#fbbf24','#4ade80','#34d399','#10b981'], borderWidth: 2, borderRadius: 8, borderSkipped: false }]
        },
        options: { ...chartDefaults, plugins: { ...chartDefaults.plugins, legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1, font: { size: 11 } } }, x: { grid: { display: false }, ticks: { font: { size: 11 } } } } }
    });

    // 5. SGPA Line
    new Chart(document.getElementById('sgpaChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($sgpaBySemester->pluck('semester')->map(fn($s) => 'Sem ' . $s)) !!},
            datasets: [{ label: 'Avg SGPA', data: {!! json_encode($sgpaBySemester->pluck('avg_sgpa')) !!}, borderColor: '#8b5cf6', backgroundColor: 'rgba(139,92,246,0.08)', fill: true, tension: 0.4, pointBackgroundColor: '#8b5cf6', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 5, pointHoverRadius: 7 }]
        },
        options: { ...chartDefaults, plugins: { ...chartDefaults.plugins, legend: { display: false } }, scales: { y: { min: 0, max: 10, grid: { color: '#f1f5f9' }, ticks: { font: { size: 11 } } }, x: { grid: { display: false }, ticks: { font: { size: 11 } } } } }
    });

</script>

@endsection
