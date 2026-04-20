@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Reset Password</h1>
    <p class="text-slate-400 text-sm mt-0.5">Update your account password</p>
  </div>
</div>

@if(session('success'))
<div class="flex items-start gap-3 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-sm">
  <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
  <span>{{ session('success') }}</span>
</div>
@endif

@if($errors->any())
<div class="flex items-start gap-3 bg-red-50 border border-red-100 text-red-700 px-4 py-3 rounded-xl mb-5 text-sm">
  <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
  <div>
    @foreach($errors->all() as $error)
      <div>{{ $error }}</div>
    @endforeach
  </div>
</div>
@endif

<div class="max-w-lg">
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <form action="{{ route('admin.password.update') }}" method="POST" class="space-y-4">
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

      <div class="pt-2">
        <button type="submit"
          class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-xl transition-colors text-sm">
          Update Password
        </button>
      </div>
    </form>
  </div>
</div>

@endsection
