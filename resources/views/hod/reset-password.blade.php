@extends('layouts.hod')
@section('title', 'Change Password')

@section('content')
<div class="space-y-6">
  <div>
    <h2 class="text-2xl font-bold text-slate-900">Change Password</h2>
    <p class="text-slate-500 text-sm mt-1">Update your HOD account password</p>
  </div>

  @if($errors->any())
  <div class="flex items-start gap-3 bg-red-50 border border-red-100 text-red-700 px-4 py-3 rounded-xl text-sm">
    <i class="fas fa-circle-exclamation mt-0.5 shrink-0"></i>
    <div>
      @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
      @endforeach
    </div>
  </div>
  @endif

  <div class="max-w-xl">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
      <form action="{{ route('hod.password.update') }}" method="POST" class="space-y-4">
        @csrf

        <div>
          <label for="current_password" class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Current Password</label>
          <input type="password" name="current_password" id="current_password" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        </div>

        <div>
          <label for="new_password" class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">New Password</label>
          <input type="password" name="new_password" id="new_password" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        </div>

        <div>
          <label for="new_password_confirmation" class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-1.5">Confirm New Password</label>
          <input type="password" name="new_password_confirmation" id="new_password_confirmation" required
            class="w-full border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition">
        </div>

        <button type="submit"
          class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl transition-colors text-sm">
          Update Password
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

