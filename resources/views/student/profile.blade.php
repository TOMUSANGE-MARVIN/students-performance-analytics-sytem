@extends('layouts.student')
@section('title', 'My Profile')

@section('content')
<div class="space-y-6">
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <div class="flex items-center gap-4">
      <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 flex items-center justify-center text-white text-xl font-bold">
        {{ strtoupper(substr($student->name, 0, 1)) }}
      </div>
      <div>
        <h2 class="text-xl font-bold text-slate-900">{{ $student->name }}</h2>
        <p class="text-sm text-slate-500">{{ $student->enrollment_no }}</p>
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-3">
      <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Academic Details</h3>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Department:</span> {{ $student->course?->department?->name ?? 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Course:</span> {{ $student->course?->name ?? 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Current Year:</span> {{ $student->current_year ?? 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Current Semester:</span> {{ $student->current_semester ?? 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">CGPA:</span> {{ number_format((float)($student->summary?->cgpa ?? 0), 2) }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-3">
      <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider">Personal Details</h3>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Email:</span> {{ $student->email ?? auth()->user()->email ?? 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Phone:</span> {{ $student->contact?->student_mobile ?? 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Father Mobile:</span> {{ $student->contact?->father_mobile ?? 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">DOB:</span> {{ $student->dob ?: 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Gender:</span> {{ $student->gender ?: 'N/A' }}</p>
      <p class="text-sm text-slate-700"><span class="text-slate-400">Address:</span> {{ $student->address ?: 'N/A' }}</p>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <h3 class="text-sm font-bold text-slate-700 uppercase tracking-wider mb-4">Performance Snapshot</h3>
    @if($completedResults->isNotEmpty())
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-4">
          <p class="text-xs text-emerald-700 font-semibold uppercase">Completed Semesters</p>
          <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $completedResults->count() }}</p>
        </div>
        <div class="rounded-xl bg-sky-50 border border-sky-100 p-4">
          <p class="text-xs text-sky-700 font-semibold uppercase">Best Semester</p>
          <p class="text-sm font-bold text-sky-700 mt-1">Sem {{ $bestSemester->semester }} • {{ number_format((float)$bestSemester->sgpa, 2) }}</p>
        </div>
        <div class="rounded-xl bg-amber-50 border border-amber-100 p-4">
          <p class="text-xs text-amber-700 font-semibold uppercase">Lowest Semester</p>
          <p class="text-sm font-bold text-amber-700 mt-1">Sem {{ $worstSemester->semester }} • {{ number_format((float)$worstSemester->sgpa, 2) }}</p>
        </div>
      </div>
    @else
      <p class="text-sm text-slate-400">No semester results have been recorded yet.</p>
    @endif
  </div>
</div>
@endsection
