@extends('layouts.app')

@section('content')

{{-- ── Header ── --}}
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Students</h1>
        <p class="text-slate-400 text-sm mt-0.5">Manage all enrolled students</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <button onclick="openModal()"
            class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm shadow-sm shadow-emerald-200">
            <i class="fas fa-plus text-xs"></i> Add Student
        </button>
        @php $isSuperAdmin = Auth::check() && Auth::user()->role === 'super_admin'; @endphp
        @if($isSuperAdmin)
        <button onclick="document.getElementById('csvModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
            <i class="fas fa-file-arrow-up text-xs text-emerald-600"></i> Import CSV
        </button>
        <form action="{{ route('admin.students.deleteAll') }}" method="POST" id="deleteAllStudentsForm" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="inline-flex items-center gap-2 bg-white border border-red-200 hover:bg-red-50 text-red-600 font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">
                <i class="fas fa-trash-can text-xs"></i> Delete All
            </button>
        </form>
        @endif
    </div>
</div>

{{-- ── Filters ── --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
    <form method="GET" action="{{ route('admin.students') }}">
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-3 items-end">

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Search</label>
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Name or enrollment..."
                        class="w-full pl-8 pr-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Academic Year</label>
                <select name="academic_year" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                    <option value="">All Years</option>
                    @foreach($academicYears as $ay)
                    <option value="{{ $ay }}" {{ $academicYear == $ay ? 'selected' : '' }}>{{ $ay }}</option>
                    @endforeach
                    @php $cy=(int)date('Y'); $defaultYears=[]; for($y=$cy;$y>=$cy-5;$y--) $defaultYears[]=$y.'/'.($y+1); @endphp
                    @foreach($defaultYears as $dy)
                        @if(!$academicYears->contains($dy))
                        <option value="{{ $dy }}" {{ $academicYear == $dy ? 'selected' : '' }}>{{ $dy }}</option>
                        @endif
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Department</label>
                <select name="department_id" id="filter_department_id" onchange="loadFilterCourses(this.value)"
                    class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>{{ $dept->name }} ({{ $dept->code }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Course</label>
                <select name="course_id" id="filter_course_id" onchange="updateFilterYearSemester()"
                    class="w-full px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                    <option value="">All Courses</option>
                    @foreach($courses as $c)
                    <option value="{{ $c->id }}" data-duration="{{ $c->duration_years }}" {{ $courseId == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Year : Semester</label>
                <div class="flex gap-1.5">
                    <select name="current_year" id="filter_current_year"
                        class="w-1/2 px-2 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                        <option value="">Yr</option>
                        @if($selectedCourse)
                            @for($i=1;$i<=$selectedCourse->duration_years;$i++)
                            <option value="{{ $i }}" {{ $currentYear == $i ? 'selected' : '' }}>Y{{ $i }}</option>
                            @endfor
                        @endif
                    </select>
                    <select name="current_semester" id="filter_current_semester"
                        class="w-1/2 px-2 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
                        <option value="">Sem</option>
                        <option value="1" {{ $currentSemester == '1' ? 'selected' : '' }}>S1</option>
                        <option value="2" {{ $currentSemester == '2' ? 'selected' : '' }}>S2</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">&nbsp;</label>
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-xl transition-colors text-sm">
                    <i class="fas fa-filter mr-1 text-xs"></i> Filter
                </button>
            </div>
        </div>

        @if($departmentId || $courseId || $academicYear || $currentYear || $currentSemester || $search)
        <div class="mt-4 flex flex-wrap gap-2 items-center pt-4 border-t border-slate-50">
            <span class="text-xs text-slate-400 font-semibold">Active filters:</span>
            @if($search)<span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-semibold"><i class="fas fa-magnifying-glass text-[10px]"></i> {{ $search }}</span>@endif
            @if($academicYear)<span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-semibold"><i class="fas fa-calendar text-[10px]"></i> {{ $academicYear }}</span>@endif
            @if($departmentId)<span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-semibold">Dept: {{ $departments->firstWhere('id', $departmentId)?->code }}</span>@endif
            @if($courseId)<span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-semibold">Course: {{ $courses->firstWhere('id', $courseId)?->code }}</span>@endif
            @if($currentYear && $currentSemester)<span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-semibold">Y{{ $currentYear }}:S{{ $currentSemester }}</span>
            @elseif($currentYear)<span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-semibold">Year {{ $currentYear }}</span>
            @elseif($currentSemester)<span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 border border-emerald-100 px-2.5 py-1 rounded-full text-xs font-semibold">Sem {{ $currentSemester }}</span>@endif
            <a href="{{ route('admin.students') }}" class="text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1 ml-1"><i class="fas fa-xmark"></i> Clear All</a>
        </div>
        @endif
    </form>
</div>

{{-- ── Students Table ── --}}
@if ($students->count())
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100">
                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Sr</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Reg. No</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Dept</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Course</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Yr:Sem</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Acad. Year</th>
                    <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-widest text-slate-400">Mobile</th>
                    <th class="px-5 py-3.5 text-right text-xs font-bold uppercase tracking-widest text-slate-400">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach ($students as $student)
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="px-5 py-3.5 text-slate-400 text-sm">{{ $student->sr_no }}</td>
                    <td class="px-5 py-3.5 font-semibold text-slate-800 text-sm">{{ $student->name }}</td>
                    <td class="px-5 py-3.5 font-mono text-xs text-slate-500">{{ $student->enrollment_no }}</td>
                    <td class="px-5 py-3.5 text-xs text-slate-600">{{ $student->departmentModel?->code ?? $student->department ?? '-' }}</td>
                    <td class="px-5 py-3.5 text-xs text-slate-600">{{ $student->course?->code ?? '-' }}</td>
                    <td class="px-5 py-3.5">
                        @if($student->current_year && $student->current_semester)
                            <span class="inline-flex items-center bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                {{ $student->current_year }}:{{ $student->current_semester }}
                            </span>
                        @else
                            <span class="text-slate-300">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-500">{{ $student->academic_year ?? '—' }}</td>
                    <td class="px-5 py-3.5 text-sm text-slate-600">{{ $student->contact->student_mobile ?? 'N/A' }}</td>
                    <td class="px-5 py-3.5 text-right">
                        <div class="flex justify-end gap-2">
                            <button onclick="openEditModal({{ $student->id }})"
                                class="text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-lg transition-colors">
                                Edit
                            </button>
                            <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="delete-student-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-slate-500 bg-slate-50 hover:bg-red-50 hover:text-red-600 border border-slate-200 hover:border-red-200 px-3 py-1.5 rounded-lg transition-colors">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col items-center justify-center py-16 text-center">
    <div class="w-14 h-14 rounded-2xl bg-slate-50 flex items-center justify-center mb-3">
        <i class="fas fa-user-graduate text-slate-300 text-2xl"></i>
    </div>
    <p class="text-slate-500 font-semibold">No students found</p>
    <p class="text-slate-400 text-sm mt-1">Try adjusting your filters or add a new student.</p>
</div>
@endif

<div class="mt-4">{{ $students->links() }}</div>

{{-- ═══ ADD STUDENT MODAL ═══ --}}
<div id="addStudentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl w-full max-w-3xl shadow-2xl overflow-y-auto max-h-[92vh]">
        <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 sticky top-0 bg-white z-10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="fas fa-user-plus text-emerald-600"></i>
                </div>
                <h2 class="font-bold text-slate-900">Add New Student</h2>
            </div>
            <button onclick="closeModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition-colors">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.students.store') }}" method="POST" class="p-6 space-y-6">
            @csrf

            {{-- Academic Structure --}}
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Academic Structure</p>
                <div class="grid grid-cols-2 gap-4">
                    @php $inp = 'w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition'; @endphp
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Registration No</label>
                        <input type="text" name="enrollment_no" id="add_enrollment_no" placeholder="e.g. 2023-08-17099" pattern="\d{4}-\d{2}-\d{5}" title="Format: YYYY-MM-NNNNN" class="{{ $inp }}" required>
                        <p class="text-xs text-slate-400 mt-1">Format: YYYY-MM-NNNNN</p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Academic Year</label>
                        <select name="academic_year" id="add_academic_year" class="{{ $inp }}">
                            <option value="">Select Academic Year</option>
                            @php $cy=(int)date('Y'); for($y=$cy;$y>=$cy-5;$y--) echo '<option value="'.$y.'/'.($y+1).'">'.$y.'/'.($y+1).'</option>'; @endphp
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Department</label>
                        <select name="department_id" id="add_department_id" onchange="loadAddCourses(this.value)" class="{{ $inp }}">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Course</label>
                        <select name="course_id" id="add_course_id" onchange="updateAddYearOptions()" class="{{ $inp }}">
                            <option value="">Select Course</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Current Year</label>
                        <select name="current_year" id="add_current_year" class="{{ $inp }}">
                            <option value="">Select Year</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Current Semester</label>
                        <select name="current_semester" id="add_current_semester" class="{{ $inp }}">
                            <option value="">Select Semester</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Personal Details --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Personal Details</p>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Name</label><input type="text" name="name" class="{{ $inp }}" required></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Student Mobile</label><input type="text" name="student_mobile" class="{{ $inp }}"></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Father Mobile</label><input type="text" name="father_mobile" class="{{ $inp }}"></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Date of Birth</label><input type="date" name="dob" class="{{ $inp }}"></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Email (Login Username)</label><input type="email" name="email" class="{{ $inp }}" required></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Login Password</label><input type="password" name="login_password" class="{{ $inp }}" minlength="6" required></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Confirm Password</label><input type="password" name="login_password_confirmation" class="{{ $inp }}" minlength="6" required></div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Gender</label>
                        <select name="gender" class="{{ $inp }}"><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select>
                    </div>
                    <div class="col-span-2"><label class="block text-xs font-semibold text-slate-500 mb-1.5">Address</label><textarea name="address" rows="2" class="{{ $inp }} resize-none"></textarea></div>
                    <div class="col-span-2"><p class="text-xs text-slate-400">These credentials are used for student portal login at <span class="font-semibold">/login</span>.</p></div>
                </div>
            </div>

            {{-- Results --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Results — SGPA per Semester</p>
                <div id="add_results_container" class="grid grid-cols-4 gap-3">
                    <p class="col-span-4 text-xs text-slate-400 italic">Select a course to see semester fields</p>
                </div>
                <div class="mt-4 max-w-xs">
                    <label class="block text-xs font-semibold text-slate-500 mb-1.5">CGPA</label>
                    <input type="text" name="cgpa" class="{{ $inp }}" placeholder="0.00">
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeModal()" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold px-5 py-2.5 rounded-xl transition-colors text-sm">Cancel</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-xl transition-colors text-sm">Save Student</button>
            </div>
        </form>
    </div>
</div>

{{-- ═══ IMPORT CSV MODAL ═══ --}}
<div id="csvModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl">
        <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center">
                    <i class="fas fa-file-arrow-up text-emerald-600"></i>
                </div>
                <h2 class="font-bold text-slate-900">Import Students via CSV</h2>
            </div>
            <button onclick="document.getElementById('csvModal').classList.add('hidden')" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100 transition-colors">
                <i class="fas fa-xmark"></i>
            </button>
        </div>
        <div class="p-6">
            <div class="flex items-start gap-3 bg-amber-50 border border-amber-100 text-amber-700 px-4 py-3 rounded-xl mb-5">
                <i class="fas fa-triangle-exclamation mt-0.5 flex-shrink-0 text-sm"></i>
                <p class="text-xs leading-relaxed font-medium">The system does not support overwriting existing entries. Duplicate records will be skipped.</p>
            </div>
            <form id="csvImportForm" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">CSV File</label>
                    <input type="file" name="csv_file" id="csvFile" accept=".csv" required
                        class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm text-slate-600 focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:text-emerald-700 file:text-xs file:font-semibold">
                    <p class="text-xs text-slate-400 mt-1.5">Only .csv files are accepted</p>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="document.getElementById('csvModal').classList.add('hidden')"
                        class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Cancel</button>
                    <button type="submit" id="importSubmitBtn"
                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ═══ EDIT STUDENT MODAL ═══ --}}
<div id="editStudentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-2xl w-full max-w-4xl shadow-2xl overflow-y-auto max-h-[92vh]">
        <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 sticky top-0 bg-white z-10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-violet-50 flex items-center justify-center">
                    <i class="fas fa-user-pen text-violet-600"></i>
                </div>
                <h2 class="font-bold text-slate-900">Edit Student</h2>
            </div>
            <button onclick="closeEditModal()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:bg-slate-100 transition-colors">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <form id="editStudentForm" method="POST" class="p-6 space-y-6">
            @csrf
            @method('PUT')
            <input type="hidden" id="edit_student_id" name="id">

            @php $inp = 'w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition'; @endphp

            {{-- Academic Structure --}}
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Academic Structure</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Registration No</label>
                        <input type="text" name="enrollment_no" id="edit_enrollment_no" placeholder="e.g. 2023-08-17099" pattern="\d{4}-\d{2}-\d{5}" class="{{ $inp }}" required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Academic Year</label>
                        <select name="academic_year" id="edit_academic_year" class="{{ $inp }}">
                            <option value="">Select Academic Year</option>
                            @php $cy=(int)date('Y'); for($y=$cy;$y>=$cy-5;$y--) echo '<option value="'.$y.'/'.($y+1).'">'.$y.'/'.($y+1).'</option>'; @endphp
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Department</label>
                        <select name="department_id" id="edit_department_id" onchange="loadEditCourses(this.value)" class="{{ $inp }}">
                            <option value="">Select Department</option>
                            @foreach($departments as $dept)<option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->code }})</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Course</label>
                        <select name="course_id" id="edit_course_id" onchange="updateEditYearOptions()" class="{{ $inp }}">
                            <option value="">Select Course</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Current Year</label>
                        <select name="current_year" id="edit_current_year" class="{{ $inp }}"><option value="">Select Year</option></select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Current Semester</label>
                        <select name="current_semester" id="edit_current_semester" class="{{ $inp }}">
                            <option value="">Select Semester</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Personal Details --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Personal Details</p>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Name</label><input type="text" name="name" id="edit_name" class="{{ $inp }}" required></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Student Mobile</label><input type="text" name="student_mobile" id="edit_student_mobile" class="{{ $inp }}"></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Father Mobile</label><input type="text" name="father_mobile" id="edit_father_mobile" class="{{ $inp }}"></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Date of Birth</label><input type="date" name="dob" id="edit_dob" class="{{ $inp }}"></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Email (Login Username)</label><input type="email" name="email" id="edit_email" class="{{ $inp }}" required></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Reset Login Password</label><input type="password" name="login_password" id="edit_login_password" class="{{ $inp }}" minlength="6" placeholder="Leave blank to keep current"></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Confirm New Password</label><input type="password" name="login_password_confirmation" id="edit_login_password_confirmation" class="{{ $inp }}" minlength="6"></div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1.5">Gender</label>
                        <select name="gender" id="edit_gender" class="{{ $inp }}"><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select>
                    </div>
                    <div class="col-span-2"><label class="block text-xs font-semibold text-slate-500 mb-1.5">Address</label><textarea name="address" id="edit_address" rows="2" class="{{ $inp }} resize-none"></textarea></div>
                    <div><label class="block text-xs font-semibold text-slate-500 mb-1.5">CGPA</label><input type="number" name="cgpa" id="edit_cgpa" class="{{ $inp }}" step="0.01" min="0"></div>
                    <div class="col-span-2"><p class="text-xs text-slate-400">If the student has no login account yet, updating this form will create one automatically.</p></div>
                </div>
            </div>

            {{-- Results --}}
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-4">Results — SGPA per Semester</p>
                <div id="edit_results_container" class="grid grid-cols-4 gap-3">
                    <p class="col-span-4 text-xs text-slate-400 italic">Loading...</p>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeEditModal()" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold px-5 py-2.5 rounded-xl transition-colors text-sm">Cancel</button>
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-xl transition-colors text-sm">Update Student</button>
            </div>
        </form>
    </div>
</div>

<script>
    const coursesApiUrl = "{{ url('admin/api/departments') }}";

    function loadFilterCourses(departmentId) {
        const courseSelect = document.getElementById('filter_course_id');
        const yearSelect = document.getElementById('filter_current_year');
        courseSelect.innerHTML = '<option value="">All Courses</option>';
        yearSelect.innerHTML = '<option value="">Yr</option>';
        if (!departmentId) return;
        fetch(`${coursesApiUrl}/${departmentId}/courses`).then(r => r.json()).then(courses => {
            courses.forEach(c => { courseSelect.innerHTML += `<option value="${c.id}" data-duration="${c.duration_years}">${c.name} (${c.code})</option>`; });
        });
    }

    function updateFilterYearSemester() {
        const courseSelect = document.getElementById('filter_course_id');
        const yearSelect = document.getElementById('filter_current_year');
        const selected = courseSelect.options[courseSelect.selectedIndex];
        const duration = selected ? parseInt(selected.dataset.duration) : 0;
        yearSelect.innerHTML = '<option value="">Yr</option>';
        for (let i = 1; i <= duration; i++) yearSelect.innerHTML += `<option value="${i}">Year ${i}</option>`;
    }

    function loadAddCourses(departmentId) {
        console.log('loadAddCourses called with departmentId:', departmentId);
        const courseSelect = document.getElementById('add_course_id');
        const yearSelect = document.getElementById('add_current_year');
        console.log('Course select element:', courseSelect);
        
        courseSelect.innerHTML = '<option value="">Select Course</option>';
        yearSelect.innerHTML = '<option value="">Select Year</option>';
        if (!departmentId) return;
        
        const apiUrl = `${coursesApiUrl}/${departmentId}/courses`;
        console.log('Fetching from URL:', apiUrl);
        courseSelect.innerHTML = '<option value="">Loading courses...</option>';
        
        fetch(apiUrl)
            .then(r => {
                console.log('Response status:', r.status);
                if (!r.ok) throw new Error('Network response was not ok');
                return r.json();
            })
            .then(courses => {
                console.log('Courses received:', courses);
                courseSelect.innerHTML = '<option value="">Select Course</option>';
                if (courses.length === 0) {
                    courseSelect.innerHTML += '<option value="">No courses available</option>';
                    return;
                }
                courses.forEach(c => { 
                    courseSelect.innerHTML += `<option value="${c.id}" data-duration="${c.duration_years}" data-type="${c.course_type}">${c.name} (${c.code})</option>`; 
                });
                console.log('Courses loaded successfully');
            })
            .catch(error => {
                console.error('Error loading courses:', error);
                courseSelect.innerHTML = '<option value="">Error loading courses</option>';
            });
    }

    function updateAddYearOptions() {
        const courseSelect = document.getElementById('add_course_id');
        const yearSelect = document.getElementById('add_current_year');
        const semesterSelect = document.getElementById('add_current_semester');
        const resultsContainer = document.getElementById('add_results_container');
        const selected = courseSelect.options[courseSelect.selectedIndex];
        const duration = selected ? parseInt(selected.dataset.duration) : 0;
        
        // Populate year dropdown
        yearSelect.innerHTML = '<option value="">Select Year</option>';
        for (let i = 1; i <= duration; i++) {
            yearSelect.innerHTML += `<option value="${i}">Year ${i}</option>`;
        }
        
        // Populate semester dropdown (total semesters = duration × 2)
        const totalSemesters = duration * 2;
        semesterSelect.innerHTML = '<option value="">Select Semester</option>';
        for (let i = 1; i <= totalSemesters; i++) {
            semesterSelect.innerHTML += `<option value="${i}">Semester ${i}</option>`;
        }
        
        // Populate SGPA results fields
        const inputClass = "{{ $inp }}";
        resultsContainer.innerHTML = '';
        if (totalSemesters > 0) {
            for (let i = 1; i <= totalSemesters; i++) {
                resultsContainer.innerHTML += `<div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Sem ${i}</label><input type="text" name="result_${i}" class="${inputClass}" placeholder="0.00"></div>`;
            }
        } else {
            resultsContainer.innerHTML = '<p class="col-span-4 text-xs text-slate-400 italic">Select a course to see semester fields</p>';
        }
    }

    document.getElementById('add_enrollment_no')?.addEventListener('input', function() {
        const match = this.value.match(/^(\d{4})/);
        if (match) {
            const joinYear = parseInt(match[1]);
            const ayValue = `${joinYear}/${joinYear + 1}`;
            const aySelect = document.getElementById('add_academic_year');
            for (let opt of aySelect.options) { if (opt.value === ayValue) { aySelect.value = ayValue; break; } }
        }
    });

    function loadEditCourses(departmentId, preselectedCourseId, preselectedYear, preselectedSemester, existingResults) {
        const courseSelect = document.getElementById('edit_course_id');
        const yearSelect = document.getElementById('edit_current_year');
        courseSelect.innerHTML = '<option value="">Select Course</option>';
        yearSelect.innerHTML = '<option value="">Select Year</option>';
        if (!departmentId) return;
        
        courseSelect.innerHTML = '<option value="">Loading courses...</option>';
        
        fetch(`${coursesApiUrl}/${departmentId}/courses`)
            .then(r => {
                if (!r.ok) throw new Error('Network response was not ok');
                return r.json();
            })
            .then(courses => {
                courseSelect.innerHTML = '<option value="">Select Course</option>';
                courses.forEach(c => {
                    const sel = (preselectedCourseId && c.id == preselectedCourseId) ? 'selected' : '';
                    courseSelect.innerHTML += `<option value="${c.id}" data-duration="${c.duration_years}" ${sel}>${c.name} (${c.code})</option>`;
                });
                if (preselectedCourseId) updateEditYearOptions(preselectedYear, preselectedSemester, existingResults);
            })
            .catch(error => {
                console.error('Error loading courses:', error);
                courseSelect.innerHTML = '<option value="">Error loading courses</option>';
            });
    }

    function updateEditYearOptions(preselectedYear = null, preselectedSemester = null, existingResults = null) {
        const courseSelect = document.getElementById('edit_course_id');
        const yearSelect = document.getElementById('edit_current_year');
        const semesterSelect = document.getElementById('edit_current_semester');
        const resultsContainer = document.getElementById('edit_results_container');
        const selected = courseSelect.options[courseSelect.selectedIndex];
        const duration = selected ? parseInt(selected.dataset.duration) : 0;
        
        // Populate year dropdown
        yearSelect.innerHTML = '<option value="">Select Year</option>';
        for (let i = 1; i <= duration; i++) {
            const sel = (preselectedYear && i == preselectedYear) ? 'selected' : '';
            yearSelect.innerHTML += `<option value="${i}" ${sel}>Year ${i}</option>`;
        }
        
        // Populate semester dropdown (total semesters = duration × 2)
        const totalSemesters = duration * 2;
        semesterSelect.innerHTML = '<option value="">Select Semester</option>';
        for (let i = 1; i <= totalSemesters; i++) {
            const sel = (preselectedSemester && i == preselectedSemester) ? 'selected' : '';
            semesterSelect.innerHTML += `<option value="${i}" ${sel}>Semester ${i}</option>`;
        }
        
        // Populate SGPA results fields
        const inputClass = "{{ $inp }}";
        resultsContainer.innerHTML = '';
        if (totalSemesters > 0) {
            for (let i = 1; i <= totalSemesters; i++) {
                const existingValue = existingResults ? (existingResults.find(r => r.semester == i)?.sgpa ?? '') : '';
                resultsContainer.innerHTML += `<div><label class="block text-xs font-semibold text-slate-500 mb-1.5">Sem ${i} SGPA</label><input type="number" name="result_${i}" id="edit_result_${i}" class="${inputClass}" step="0.01" min="0" value="${existingValue}"></div>`;
            }
        } else {
            resultsContainer.innerHTML = '<p class="col-span-4 text-xs text-slate-400 italic">Select a course to see semester fields</p>';
        }
    }

    function openEditModal(studentId) {
        fetch(`{{ url('admin/students') }}/${studentId}/edit`)
            .then(response => { if (!response.ok) throw new Error('Network response was not ok'); return response.json(); })
            .then(data => {
                document.getElementById('edit_student_id').value = data.id ?? '';
                document.getElementById('edit_enrollment_no').value = data.enrollment_no ?? '';
                document.getElementById('edit_name').value = data.name ?? '';
                document.getElementById('edit_email').value = data.user_account?.email ?? data.email ?? '';
                document.getElementById('edit_login_password').value = '';
                document.getElementById('edit_login_password_confirmation').value = '';
                document.getElementById('edit_dob').value = data.dob ?? '';
                document.getElementById('edit_address').value = data.address ?? '';
                document.getElementById('edit_gender').value = data.gender ?? '';
                document.getElementById('edit_academic_year').value = data.academic_year ?? '';
                if (data.department_id) { 
                    document.getElementById('edit_department_id').value = data.department_id; 
                    loadEditCourses(data.department_id, data.course_id, data.current_year, data.current_semester, data.results); 
                }
                if (data.contact) { document.getElementById('edit_student_mobile').value = data.contact.student_mobile ?? ''; document.getElementById('edit_father_mobile').value = data.contact.father_mobile ?? ''; } else { document.getElementById('edit_student_mobile').value = ''; document.getElementById('edit_father_mobile').value = ''; }
                if (data.summary) { document.getElementById('edit_cgpa').value = data.summary.cgpa ?? 0; } else { document.getElementById('edit_cgpa').value = 0; }
                document.getElementById('editStudentForm').action = `{{ url('/admin/students') }}/${studentId}`;
                document.getElementById('editStudentModal').classList.remove('hidden');
            })
            .catch(error => { alert("Failed to load student data."); console.error(error); });
    }

    function closeEditModal() { document.getElementById('editStudentModal').classList.add('hidden'); }
    function openModal() { document.getElementById('addStudentModal').classList.remove('hidden'); }
    function closeModal() { document.getElementById('addStudentModal').classList.add('hidden'); }

    document.getElementById('csvImportForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const submitBtn = document.getElementById('importSubmitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Importing...';
        const formData = new FormData(this);
        fetch("{{ route('admin.students.import') }}", { method: 'POST', body: formData, headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } })
            .then(response => { if (!response.ok) return response.json().then(err => { throw err; }); return response.json(); })
            .then(data => { document.getElementById('csvModal').classList.add('hidden'); Swal.fire({ icon: 'success', title: 'Import Successful', text: data.message || 'Students imported successfully!', confirmButtonColor: '#16a34a' }).then(() => location.reload()); })
            .catch(error => { let msg = 'An error occurred during import'; if (error.message) msg = error.message; else if (error.errors?.csv_file) msg = error.errors.csv_file[0]; Swal.fire({ icon: 'error', title: 'Import Failed', html: msg, confirmButtonColor: '#16a34a' }); })
            .finally(() => { submitBtn.disabled = false; submitBtn.innerHTML = 'Import'; document.getElementById('csvFile').value = ''; });
    });

    document.getElementById('deleteAllStudentsForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Delete ALL Students?',
            html: `<div class="text-left"><p class="mb-3">This will <strong>permanently delete</strong> all student records.</p><p class="font-bold">This action cannot be undone!</p></div>`,
            icon: 'warning', showCancelButton: true, confirmButtonColor: '#16a34a', cancelButtonColor: '#94a3b8', confirmButtonText: 'Continue', cancelButtonText: 'Cancel',
        }).then((firstResult) => {
            if (firstResult.isConfirmed) {
                Swal.fire({
                    title: 'Confirm Deletion',
                    html: `<div class="text-left"><p>Type <strong>DELETE</strong> to confirm:</p><input type="text" id="confirmDeleteInput" class="swal2-input mt-2" placeholder="Type DELETE here"></div>`,
                    icon: 'error', showCancelButton: true, confirmButtonColor: '#16a34a', cancelButtonColor: '#94a3b8', confirmButtonText: 'Delete All', cancelButtonText: 'Cancel', focusConfirm: false,
                    preConfirm: () => { if (document.getElementById('confirmDeleteInput').value !== 'DELETE') { Swal.showValidationMessage('You must type "DELETE" to confirm'); return false; } return true; }
                }).then((finalResult) => { if (finalResult.isConfirmed) this.submit(); });
            }
        });
    });

    document.querySelectorAll('.delete-student-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Delete Student?', text: "Are you sure you want to delete this student? This action cannot be undone.",
                icon: 'question', showCancelButton: true, confirmButtonColor: '#16a34a', cancelButtonColor: '#94a3b8', confirmButtonText: 'Yes, delete!',
            }).then((result) => { if (result.isConfirmed) this.submit(); });
        });
    });
</script>

@endsection
