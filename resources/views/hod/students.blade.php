@extends('layouts.hod')
@section('title', 'Students')

@section('content')
<div class="space-y-6">

  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-900">Students</h2>
      <p class="text-slate-500 text-sm mt-1">All students in {{ $dept->name }}</p>
    </div>
  </div>

  <!-- Filter Form -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
    <form method="GET" action="{{ route('hod.students') }}" class="flex flex-wrap items-end gap-3">
      <div class="flex-1 min-w-48">
        <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Search Student</label>
        <div class="relative">
          <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Name or enrollment number..."
            class="w-full pl-9 pr-3 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        </div>
      </div>
      <div class="min-w-44">
        <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Academic Year</label>
        <select name="academic_year"
          class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
          <option value="">All Years</option>
          @foreach($academicYears as $year)
            <option value="{{ $year }}" {{ request('academic_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex gap-2">
        <button type="submit"
          class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors flex items-center gap-2">
          <i class="fas fa-filter"></i> Filter
        </button>
        @if(request()->hasAny(['search','academic_year']))
        <a href="{{ route('hod.students') }}"
          class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold px-4 py-2.5 rounded-xl text-sm transition-colors flex items-center gap-2">
          <i class="fas fa-times"></i> Clear
        </a>
        @endif
      </div>
    </form>
  </div>

  <!-- Table Card -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

    @if($students->isNotEmpty())
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">#</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Enrollment No</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Course</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Year : Sem</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">CGPA</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Performance</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          @foreach($students as $index => $student)
          <tr class="hover:bg-slate-50/60 transition-colors">
            <td class="px-6 py-4 text-sm text-slate-400 font-medium">{{ $students->firstItem() + $index }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                  {{ substr($student->name, 0, 1) }}
                </div>
                <p class="text-sm font-semibold text-slate-800">{{ $student->name }}</p>
              </div>
            </td>
            <td class="px-6 py-4">
              <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg font-mono">
                {{ $student->enrollment_no ?? 'N/A' }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm text-slate-600">{{ $student->course->name ?? 'N/A' }}</td>
            <td class="px-6 py-4 text-sm text-slate-600 font-medium">
              Y{{ $student->current_year ?? '—' }} : S{{ $student->current_semester ?? '—' }}
            </td>
            <td class="px-6 py-4">
              @php
                $cgpa = $student->summary?->cgpa;
                if ($cgpa === null) {
                    $cgpa = $student->results->whereNotNull('sgpa')->avg('sgpa') ?? 0;
                }
              @endphp
              <span class="text-sm font-bold
                {{ $cgpa >= 3.5 ? 'text-emerald-600' : ($cgpa >= 2.5 ? 'text-sky-600' : ($cgpa >= 1.5 ? 'text-amber-500' : 'text-red-500')) }}">
                {{ number_format($cgpa, 2) }}
              </span>
            </td>
            <td class="px-6 py-4">
              <a href="{{ route('hod.students.performance', $student->id) }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-emerald-100 hover:text-emerald-700 px-3 py-1.5 rounded-lg transition-colors">
                <i class="fas fa-chart-line"></i> View Trends
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    @if($students->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">
      {{ $students->withQueryString()->links() }}
    </div>
    @endif

    @else
    <!-- Empty State -->
    <div class="flex flex-col items-center justify-center py-20 text-center">
      <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
        <i class="fas fa-user-graduate text-slate-400 text-2xl"></i>
      </div>
      <h3 class="text-base font-bold text-slate-700 mb-1">No Students Found</h3>
      <p class="text-sm text-slate-400 max-w-xs">
        {{ request()->hasAny(['search','academic_year']) ? 'No students match your search criteria.' : 'There are no students in your department yet.' }}
      </p>
    </div>
    @endif

  </div>

</div>
@endsection
