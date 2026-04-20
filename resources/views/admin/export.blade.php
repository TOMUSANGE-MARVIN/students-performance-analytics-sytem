@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Export Student Data</h1>
    <p class="text-slate-400 text-sm mt-0.5">Download all student records as a CSV file</p>
  </div>
</div>

<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
  <div class="flex items-start gap-4">
    <div class="w-12 h-12 rounded-xl bg-emerald-50 border border-emerald-100 flex items-center justify-center shrink-0">
      <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    </div>
    <div class="flex-1">
      <h2 class="text-base font-semibold text-slate-900 mb-1">All Student Data — CSV Export</h2>
      <p class="text-sm text-slate-500 mb-4">This will export all student records including basic info, contact details, attendance, and results into a single CSV file.</p>
      <form method="GET" action="{{ route('admin.export.download') }}">
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2.5 rounded-xl transition-colors text-sm inline-flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
          Download CSV
        </button>
      </form>
    </div>
  </div>
</div>
@endsection
