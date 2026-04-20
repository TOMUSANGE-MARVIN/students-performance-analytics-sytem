@extends('layouts.student')
@section('title', 'Account Not Linked')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center">
  <div class="text-center max-w-md mx-auto">

    <!-- Icon -->
    <div class="w-24 h-24 rounded-3xl bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-6">
      <i class="fas fa-user-xmark text-indigo-400 text-4xl"></i>
    </div>

    <!-- Title -->
    <h2 class="text-2xl font-bold text-slate-900 mb-3">Student Record Not Linked</h2>

    <!-- Message -->
    <p class="text-slate-500 text-sm leading-relaxed mb-8">
      Your account is not yet linked to a student record. Please contact your administrator to have your record set up in the system.
    </p>

    <!-- Info Box -->
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 mb-8 text-left">
      <div class="flex items-start gap-3">
        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center flex-shrink-0 mt-0.5">
          <i class="fas fa-circle-info text-amber-600 text-sm"></i>
        </div>
        <div>
          <p class="text-xs font-semibold text-amber-800 mb-1">What to do next</p>
          <ul class="text-xs text-amber-700 space-y-1 list-disc list-inside">
            <li>Contact your department administrator</li>
            <li>Provide your full name and registration number</li>
            <li>Ask them to link your account to your student record</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Account Info -->
    <div class="bg-white border border-slate-100 shadow-sm rounded-2xl p-4 mb-8 text-left">
      <p class="text-xs font-semibold uppercase tracking-widest text-slate-400 mb-3">Your Account</p>
      <div class="space-y-2">
        <div class="flex items-center gap-3">
          <i class="fas fa-user text-slate-400 w-4 text-center text-sm"></i>
          <span class="text-sm text-slate-700 font-medium">{{ auth()->user()->name ?? 'N/A' }}</span>
        </div>
        <div class="flex items-center gap-3">
          <i class="fas fa-envelope text-slate-400 w-4 text-center text-sm"></i>
          <span class="text-sm text-slate-600">{{ auth()->user()->email ?? 'N/A' }}</span>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-3 justify-center">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
          class="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-6 py-2.5 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
          <i class="fas fa-right-from-bracket"></i> Back to Login
        </button>
      </form>
      <button onclick="window.location.reload()"
        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
        <i class="fas fa-rotate-right"></i> Refresh Page
      </button>
    </div>

  </div>
</div>
@endsection
