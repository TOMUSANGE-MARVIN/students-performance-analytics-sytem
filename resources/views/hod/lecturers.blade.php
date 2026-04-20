@extends('layouts.hod')
@section('title', 'Lecturers')

@section('content')
<div class="space-y-6">

  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-900">Lecturers</h2>
      <p class="text-slate-500 text-sm mt-1">Manage and monitor lecturer performance — {{ $dept->name }}</p>
    </div>
    <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold px-3 py-1.5 rounded-xl">
      <i class="fas fa-users"></i> {{ $lecturers->count() }} Lecturer{{ $lecturers->count() !== 1 ? 's' : '' }}
    </span>
  </div>

  <!-- Table Card -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

    @if($lecturers->isNotEmpty())
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-50 border-b border-slate-100">
          <tr>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">#</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Name</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Email</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Course Units</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Students Taught</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Avg Marks</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Performance</th>
            <th class="text-left px-6 py-3.5 text-xs font-bold uppercase tracking-widest text-slate-400">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-50">
          @foreach($lecturers as $index => $lecturer)
          <tr class="hover:bg-slate-50/60 transition-colors">
            <td class="px-6 py-4 text-sm text-slate-400 font-medium">{{ $index + 1 }}</td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                  {{ substr($lecturer->name, 0, 1) }}
                </div>
                <div>
                  <p class="text-sm font-semibold text-slate-800">{{ $lecturer->name }}</p>
                  <p class="text-xs text-slate-400">Lecturer</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-slate-600">{{ $lecturer->email }}</td>
            <td class="px-6 py-4">
              <span class="inline-flex items-center gap-1 bg-sky-50 text-sky-700 text-xs font-semibold px-2.5 py-1 rounded-lg">
                <i class="fas fa-book-open text-xs"></i>
                {{ $lecturer->courseUnits->count() ?? 0 }}
              </span>
            </td>
            <td class="px-6 py-4 text-sm text-slate-600 font-medium">
              {{ number_format($lecturer->total_students ?? 0) }}
            </td>
            <td class="px-6 py-4">
              <span class="text-sm font-bold {{ ($lecturer->avg_marks ?? 0) >= 70 ? 'text-emerald-600' : (($lecturer->avg_marks ?? 0) >= 50 ? 'text-amber-500' : 'text-red-500') }}">
                {{ number_format($lecturer->avg_marks ?? 0, 1) }}
              </span>
            </td>
            <td class="px-6 py-4">
              @if(($lecturer->avg_marks ?? 0) >= 70)
                <span class="badge bg-emerald-100 text-emerald-700">
                  <i class="fas fa-circle-check mr-1 text-xs"></i> Good
                </span>
              @elseif(($lecturer->avg_marks ?? 0) >= 50)
                <span class="badge bg-amber-100 text-amber-700">
                  <i class="fas fa-circle-minus mr-1 text-xs"></i> Average
                </span>
              @else
                <span class="badge bg-red-100 text-red-700">
                  <i class="fas fa-circle-exclamation mr-1 text-xs"></i> Needs Improvement
                </span>
              @endif
            </td>
            <td class="px-6 py-4">
              <a href="{{ route('hod.lecturers') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition-colors">
                <i class="fas fa-eye"></i> View Details
              </a>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @else
    <!-- Empty State -->
    <div class="flex flex-col items-center justify-center py-20 text-center">
      <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center mb-4">
        <i class="fas fa-users text-slate-400 text-2xl"></i>
      </div>
      <h3 class="text-base font-bold text-slate-700 mb-1">No Lecturers Found</h3>
      <p class="text-sm text-slate-400 max-w-xs">There are no lecturers assigned to your department yet.</p>
    </div>
    @endif

  </div>

</div>
@endsection
