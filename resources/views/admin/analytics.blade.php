@extends('layouts.app')

@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Performance Analytics</h1>
        <p class="text-slate-400 text-sm mt-0.5">View performance trends at all levels</p>
    </div>
</div>

{{-- Filters --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
    <div class="flex flex-wrap items-end gap-4">
        <div class="min-w-[200px]">
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department</label>
            <select id="filter_department" onchange="loadCourses(this.value)"
                class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->code }})</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-[200px]">
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course</label>
            <select id="filter_course" onchange="loadStudents(this.value)"
                class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                <option value="">All Courses</option>
            </select>
        </div>
        <div class="min-w-[200px]">
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Student</label>
            <select id="filter_student"
                class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                <option value="">All Students</option>
            </select>
        </div>
        <div class="flex-1 min-w-[250px]">
            <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Search Student</label>
            <div class="relative">
                <input type="text" id="student_search" placeholder="Search by name or enrollment no..."
                    class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition pr-10">
                <button onclick="searchStudent()" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-emerald-600">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            <div id="search_results" class="absolute bg-white border border-slate-200 rounded-xl mt-1 shadow-lg hidden z-50 max-h-60 overflow-y-auto w-full"></div>
        </div>
        <div>
            <button onclick="loadAnalytics()" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-xl transition-colors text-sm">
                <i class="fas fa-chart-line mr-1"></i> View Analytics
            </button>
        </div>
        <div>
            <button onclick="resetFilters()" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
                <i class="fas fa-undo mr-1"></i> Reset
            </button>
        </div>
    </div>
</div>

{{-- Loading State --}}
<div id="loading_state" class="hidden">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-12 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-50 mb-4">
            <i class="fas fa-spinner fa-spin text-emerald-600 text-xl"></i>
        </div>
        <p class="text-slate-500 font-medium">Loading analytics data...</p>
    </div>
</div>

{{-- Analytics Content --}}
<div id="analytics_content">
    {{-- Initial State --}}
    <div id="initial_state" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-12 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-50 mb-4">
            <i class="fas fa-chart-pie text-emerald-600 text-2xl"></i>
        </div>
        <h3 class="text-lg font-bold text-slate-800 mb-2">Performance Analytics Dashboard</h3>
        <p class="text-slate-500 max-w-md mx-auto">Select filters above to view performance trends, or click "View Analytics" to see overall university performance.</p>
    </div>

    {{-- Overall Analytics --}}
    <div id="overall_analytics" class="hidden space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center">
                        <i class="fas fa-users text-emerald-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Students</p>
                        <p id="stat_students" class="text-2xl font-bold text-slate-800">0</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-sky-50 flex items-center justify-center">
                        <i class="fas fa-building text-sky-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Departments</p>
                        <p id="stat_departments" class="text-2xl font-bold text-slate-800">0</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-violet-50 flex items-center justify-center">
                        <i class="fas fa-book text-violet-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Courses</p>
                        <p id="stat_courses" class="text-2xl font-bold text-slate-800">0</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
                        <i class="fas fa-chart-line text-amber-600"></i>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Avg GPA</p>
                        <p id="stat_avg_gpa" class="text-2xl font-bold text-slate-800">0.00</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts Row --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Semester Trend Chart --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-700 mb-4">Average GPA by Semester</h3>
                <div style="height: 280px; position: relative;">
                    <canvas id="semesterTrendChart"></canvas>
                </div>
            </div>
            {{-- Grade Distribution Chart --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <h3 class="text-sm font-bold text-slate-700 mb-4">Grade Distribution</h3>
                <div style="height: 280px; position: relative;">
                    <canvas id="gradeDistributionChart"></canvas>
                </div>
            </div>
        </div>

        {{-- Comparison Table --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-700" id="comparison_title">Department Comparison</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full" id="comparison_table">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Code</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Students</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Avg GPA</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Performance</th>
                        </tr>
                    </thead>
                    <tbody id="comparison_body" class="divide-y divide-slate-50"></tbody>
                </table>
            </div>
        </div>

        {{-- Top Performers --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-700"><i class="fas fa-trophy text-amber-500 mr-2"></i>Top Performers</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Rank</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Enrollment No</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Course</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">CGPA</th>
                        </tr>
                    </thead>
                    <tbody id="top_performers_body" class="divide-y divide-slate-50"></tbody>
                </table>
            </div>
        </div>
    </div> {{-- End of overall_analytics --}}

    {{-- Student Analytics --}}
    <div id="student_analytics" class="hidden space-y-6">
        {{-- Student Info Card --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-start gap-4">
                <div class="w-16 h-16 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white text-2xl font-bold" id="student_avatar">S</div>
                <div class="flex-1">
                    <h2 id="student_name" class="text-xl font-bold text-slate-800"></h2>
                    <p id="student_enrollment" class="text-sm text-slate-500 font-mono"></p>
                    <div class="flex gap-4 mt-2">
                        <span class="text-xs text-slate-400"><i class="fas fa-building mr-1"></i> <span id="student_department"></span></span>
                        <span class="text-xs text-slate-400"><i class="fas fa-book mr-1"></i> <span id="student_course"></span></span>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">CGPA</p>
                    <p id="student_cgpa" class="text-3xl font-bold text-emerald-600">0.00</p>
                    <p id="student_trend" class="text-xs mt-1"></p>
                </div>
            </div>
        </div>

        {{-- Student Stats --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 text-center">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Highest SGPA</p>
                <p id="student_highest" class="text-2xl font-bold text-emerald-600">0.00</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 text-center">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Lowest SGPA</p>
                <p id="student_lowest" class="text-2xl font-bold text-red-500">0.00</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 text-center">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Trend</p>
                <p id="student_trend_text" class="text-2xl font-bold">—</p>
            </div>
        </div>

        {{-- Student Performance Chart --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h3 class="text-sm font-bold text-slate-700 mb-4">Semester-wise Performance</h3>
            <div style="height: 300px; position: relative;">
                <canvas id="studentPerformanceChart"></canvas>
            </div>
        </div>

        {{-- Results Table --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-700">Semester Results</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Semester</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">SGPA</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Grade</th>
                            <th class="px-5 py-3 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Status</th>
                        </tr>
                    </thead>
                    <tbody id="student_results_body" class="divide-y divide-slate-50"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const apiUrl = "{{ url('admin/analytics') }}";
    let semesterChart = null;
    let distributionChart = null;
    let studentChart = null;

    function loadCourses(departmentId) {
        const courseSelect = document.getElementById('filter_course');
        const studentSelect = document.getElementById('filter_student');
        courseSelect.innerHTML = '<option value="">All Courses</option>';
        studentSelect.innerHTML = '<option value="">All Students</option>';
        
        if (!departmentId) return;
        
        fetch(`${apiUrl}/courses/${departmentId}`)
            .then(r => r.json())
            .then(courses => {
                courses.forEach(c => {
                    courseSelect.innerHTML += `<option value="${c.id}">${c.name} (${c.code})</option>`;
                });
            });
    }

    function loadStudents(courseId) {
        const studentSelect = document.getElementById('filter_student');
        studentSelect.innerHTML = '<option value="">All Students</option>';
        
        if (!courseId) return;
        
        fetch(`${apiUrl}/students/${courseId}`)
            .then(r => r.json())
            .then(students => {
                students.forEach(s => {
                    studentSelect.innerHTML += `<option value="${s.id}">${s.name} (${s.enrollment_no})</option>`;
                });
            });
    }

    function searchStudent() {
        const term = document.getElementById('student_search').value.trim();
        if (!term) return;
        
        showLoading();
        fetch(`${apiUrl}/data?search=${encodeURIComponent(term)}`)
            .then(r => r.json())
            .then(data => {
                hideLoading();
                if (data.type === 'not_found') {
                    Swal.fire({ icon: 'warning', title: 'Not Found', text: 'No student found with that name or enrollment number.' });
                    return;
                }
                displayStudentAnalytics(data);
            })
            .catch(err => {
                hideLoading();
                console.error(err);
            });
    }

    function loadAnalytics() {
        const departmentId = document.getElementById('filter_department').value;
        const courseId = document.getElementById('filter_course').value;
        const studentId = document.getElementById('filter_student').value;
        
        showLoading();
        
        let url = `${apiUrl}/data?`;
        if (studentId) url += `student_id=${studentId}`;
        else if (courseId) url += `course_id=${courseId}`;
        else if (departmentId) url += `department_id=${departmentId}`;
        
        fetch(url)
            .then(r => r.json())
            .then(data => {
                hideLoading();
                if (data.type === 'student') {
                    displayStudentAnalytics(data);
                } else {
                    displayOverallAnalytics(data);
                }
            })
            .catch(err => {
                hideLoading();
                console.error(err);
            });
    }

    function displayOverallAnalytics(data) {
        document.getElementById('initial_state').classList.add('hidden');
        document.getElementById('student_analytics').classList.add('hidden');
        document.getElementById('overall_analytics').classList.remove('hidden');

        // Update stats
        document.getElementById('stat_students').textContent = data.student_count || 0;
        document.getElementById('stat_departments').textContent = data.department_count || data.courses_count || 0;
        document.getElementById('stat_courses').textContent = data.course_count || data.student_count || 0;
        
        // Calculate average GPA
        const avgGpa = data.semester_averages.length > 0 
            ? (data.semester_averages.reduce((sum, s) => sum + parseFloat(s.avg_sgpa), 0) / data.semester_averages.length).toFixed(2)
            : '0.00';
        document.getElementById('stat_avg_gpa').textContent = avgGpa;

        // Update stat labels based on level
        if (data.type === 'department') {
            document.querySelector('#stat_departments').parentElement.querySelector('p:first-child').textContent = 'Courses';
            document.querySelector('#stat_courses').parentElement.querySelector('p:first-child').textContent = 'Students';
            document.getElementById('stat_departments').textContent = data.courses_count;
            document.getElementById('stat_courses').textContent = data.student_count;
            document.getElementById('comparison_title').textContent = 'Course Comparison';
        } else if (data.type === 'course') {
            document.querySelector('#stat_departments').parentElement.classList.add('hidden');
            document.querySelector('#stat_courses').parentElement.querySelector('p:first-child').textContent = 'Students';
            document.getElementById('stat_courses').textContent = data.student_count;
            document.getElementById('comparison_title').textContent = 'Course Details';
        } else {
            document.querySelector('#stat_departments').parentElement.classList.remove('hidden');
            document.querySelector('#stat_departments').parentElement.querySelector('p:first-child').textContent = 'Departments';
            document.querySelector('#stat_courses').parentElement.querySelector('p:first-child').textContent = 'Courses';
            document.getElementById('comparison_title').textContent = 'Department Comparison';
        }

        // Semester Trend Chart
        renderSemesterChart(data.semester_averages);

        // Grade Distribution Chart
        renderDistributionChart(data.distribution);

        // Comparison Table
        renderComparisonTable(data);

        // Top Performers
        renderTopPerformers(data.top_performers);
    }

    function displayStudentAnalytics(data) {
        document.getElementById('initial_state').classList.add('hidden');
        document.getElementById('overall_analytics').classList.add('hidden');
        document.getElementById('student_analytics').classList.remove('hidden');

        const student = data.student;
        const summary = data.summary;

        document.getElementById('student_avatar').textContent = student.name.charAt(0).toUpperCase();
        document.getElementById('student_name').textContent = student.name;
        document.getElementById('student_enrollment').textContent = student.enrollment_no;
        document.getElementById('student_department').textContent = student.department;
        document.getElementById('student_course').textContent = student.course;
        document.getElementById('student_cgpa').textContent = summary.cgpa.toFixed(2);
        document.getElementById('student_highest').textContent = summary.highest_sgpa.toFixed(2);
        document.getElementById('student_lowest').textContent = summary.lowest_sgpa.toFixed(2);

        // Trend
        const trendEl = document.getElementById('student_trend');
        const trendTextEl = document.getElementById('student_trend_text');
        if (summary.trend === 'improving') {
            trendEl.innerHTML = '<i class="fas fa-arrow-up text-emerald-500"></i> <span class="text-emerald-600">Improving</span>';
            trendTextEl.innerHTML = '<i class="fas fa-arrow-up text-emerald-500"></i>';
            trendTextEl.classList.remove('text-red-500', 'text-slate-400');
            trendTextEl.classList.add('text-emerald-500');
        } else if (summary.trend === 'declining') {
            trendEl.innerHTML = '<i class="fas fa-arrow-down text-red-500"></i> <span class="text-red-600">Declining</span>';
            trendTextEl.innerHTML = '<i class="fas fa-arrow-down text-red-500"></i>';
            trendTextEl.classList.remove('text-emerald-500', 'text-slate-400');
            trendTextEl.classList.add('text-red-500');
        } else {
            trendEl.innerHTML = '<i class="fas fa-minus text-slate-400"></i> <span class="text-slate-500">Stable</span>';
            trendTextEl.innerHTML = '<i class="fas fa-minus"></i>';
            trendTextEl.classList.remove('text-emerald-500', 'text-red-500');
            trendTextEl.classList.add('text-slate-400');
        }

        // Student Performance Chart
        renderStudentChart(data.results, student.course_duration);

        // Results Table
        const tbody = document.getElementById('student_results_body');
        tbody.innerHTML = '';
        
        const totalSemesters = student.course_duration * 2;
        for (let i = 1; i <= totalSemesters; i++) {
            const result = data.results.find(r => r.semester == i);
            const sgpa = result?.sgpa ?? null;
            const grade = getGradeFromSgpa(sgpa);
            const status = sgpa ? (sgpa >= 2.0 ? 'Pass' : 'Fail') : 'Pending';
            
            tbody.innerHTML += `
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3 text-sm font-medium text-slate-700">Semester ${i}</td>
                    <td class="px-5 py-3 text-sm font-bold ${sgpa ? 'text-slate-800' : 'text-slate-300'}">${sgpa ? sgpa.toFixed(2) : '—'}</td>
                    <td class="px-5 py-3"><span class="px-2 py-1 rounded-full text-xs font-semibold ${getGradeClass(grade)}">${grade}</span></td>
                    <td class="px-5 py-3"><span class="px-2 py-1 rounded-full text-xs font-semibold ${status === 'Pass' ? 'bg-emerald-50 text-emerald-700' : status === 'Fail' ? 'bg-red-50 text-red-700' : 'bg-slate-50 text-slate-500'}">${status}</span></td>
                </tr>
            `;
        }
    }

    function renderSemesterChart(semesterAverages) {
        const ctx = document.getElementById('semesterTrendChart').getContext('2d');
        
        if (semesterChart) semesterChart.destroy();
        
        const labels = semesterAverages.map(s => `Sem ${s.semester}`);
        const data = semesterAverages.map(s => parseFloat(s.avg_sgpa).toFixed(2));
        
        semesterChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Average GPA',
                    data: data,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 5, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    function renderDistributionChart(distribution) {
        const ctx = document.getElementById('gradeDistributionChart').getContext('2d');
        
        if (distributionChart) distributionChart.destroy();
        
        distributionChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Excellent (4.0+)', 'Good (3.0-3.99)', 'Average (2.0-2.99)', 'Below Average (<2.0)'],
                datasets: [{
                    data: [distribution.excellent, distribution.good, distribution.average, distribution.below_average],
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444'],
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 20, usePointStyle: true } }
                }
            }
        });
    }

    function renderStudentChart(results, courseDuration) {
        const ctx = document.getElementById('studentPerformanceChart').getContext('2d');
        
        if (studentChart) studentChart.destroy();
        
        const totalSemesters = courseDuration * 2;
        const labels = [];
        const data = [];
        
        for (let i = 1; i <= totalSemesters; i++) {
            labels.push(`Sem ${i}`);
            const result = results.find(r => r.semester == i);
            data.push(result?.sgpa ?? null);
        }
        
        studentChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'SGPA',
                    data: data,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: data.map(d => d >= 3.0 ? '#10b981' : d >= 2.0 ? '#f59e0b' : d ? '#ef4444' : '#cbd5e1'),
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, max: 5, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    function renderComparisonTable(data) {
        const tbody = document.getElementById('comparison_body');
        tbody.innerHTML = '';
        
        const items = data.department_comparison || data.course_comparison || [];
        
        items.forEach(item => {
            const perfBar = `<div class="w-full bg-slate-100 rounded-full h-2"><div class="h-2 rounded-full ${item.avg_gpa >= 3.0 ? 'bg-emerald-500' : item.avg_gpa >= 2.0 ? 'bg-amber-500' : 'bg-red-500'}" style="width: ${(item.avg_gpa / 5) * 100}%"></div></div>`;
            tbody.innerHTML += `
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3 text-sm font-medium text-slate-700">${item.name}</td>
                    <td class="px-5 py-3 text-sm font-mono text-slate-500">${item.code}</td>
                    <td class="px-5 py-3 text-sm text-slate-600">${item.students_count}</td>
                    <td class="px-5 py-3 text-sm font-bold text-slate-800">${item.avg_gpa.toFixed(2)}</td>
                    <td class="px-5 py-3 w-32">${perfBar}</td>
                </tr>
            `;
        });
    }

    function renderTopPerformers(performers) {
        const tbody = document.getElementById('top_performers_body');
        tbody.innerHTML = '';
        
        performers.forEach((p, i) => {
            const medal = i === 0 ? '🥇' : i === 1 ? '🥈' : i === 2 ? '🥉' : `${i + 1}`;
            tbody.innerHTML += `
                <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3 text-lg">${medal}</td>
                    <td class="px-5 py-3 text-sm font-medium text-slate-700">${p.name}</td>
                    <td class="px-5 py-3 text-sm font-mono text-slate-500">${p.enrollment_no}</td>
                    <td class="px-5 py-3 text-sm text-slate-600">${p.course}</td>
                    <td class="px-5 py-3 text-sm font-bold text-emerald-600">${p.cgpa.toFixed(2)}</td>
                </tr>
            `;
        });
    }

    function getGradeFromSgpa(sgpa) {
        if (!sgpa) return '—';
        if (sgpa >= 4.5) return 'A+';
        if (sgpa >= 4.0) return 'A';
        if (sgpa >= 3.5) return 'B+';
        if (sgpa >= 3.0) return 'B';
        if (sgpa >= 2.5) return 'C+';
        if (sgpa >= 2.0) return 'C';
        if (sgpa >= 1.5) return 'D';
        return 'F';
    }

    function getGradeClass(grade) {
        const classes = {
            'A+': 'bg-emerald-100 text-emerald-700',
            'A': 'bg-emerald-50 text-emerald-600',
            'B+': 'bg-sky-100 text-sky-700',
            'B': 'bg-sky-50 text-sky-600',
            'C+': 'bg-amber-100 text-amber-700',
            'C': 'bg-amber-50 text-amber-600',
            'D': 'bg-orange-100 text-orange-700',
            'F': 'bg-red-100 text-red-700',
            '—': 'bg-slate-100 text-slate-400',
        };
        return classes[grade] || 'bg-slate-100 text-slate-500';
    }

    function showLoading() {
        document.getElementById('loading_state').classList.remove('hidden');
        document.getElementById('analytics_content').classList.add('hidden');
    }

    function hideLoading() {
        document.getElementById('loading_state').classList.add('hidden');
        document.getElementById('analytics_content').classList.remove('hidden');
    }

    function resetFilters() {
        document.getElementById('filter_department').value = '';
        document.getElementById('filter_course').innerHTML = '<option value="">All Courses</option>';
        document.getElementById('filter_student').innerHTML = '<option value="">All Students</option>';
        document.getElementById('student_search').value = '';
        
        document.getElementById('initial_state').classList.remove('hidden');
        document.getElementById('overall_analytics').classList.add('hidden');
        document.getElementById('student_analytics').classList.add('hidden');
    }

    // Enter key to search
    document.getElementById('student_search').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') searchStudent();
    });
</script>

@endsection
