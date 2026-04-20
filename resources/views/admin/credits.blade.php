@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-6">
  <div>
    <h1 class="text-2xl font-bold text-slate-900">Project Credits</h1>
    <p class="text-slate-400 text-sm mt-0.5">The team behind this Student Performance Analysis System and Project Management</p>
  </div>
</div>

<!-- Hero banner -->
<div class="bg-gradient-to-r from-emerald-600 to-emerald-500 rounded-2xl px-8 py-10 mb-8 text-white text-center">
  <p class="text-emerald-100 text-sm font-semibold uppercase tracking-widest mb-2">5th Semester &mdash; Diploma in Computer Engineering</p>
  <h2 class="text-3xl font-bold mb-3">Built with care for educators</h2>
  <p class="text-emerald-100 max-w-2xl mx-auto text-sm leading-relaxed">
    Our Student Performance Analysis System and Project Management streamlines academic operations for college faculty. From managing student records,
    tracking attendance, and generating results, to monitoring student progress — it provides a centralized and intuitive platform.
  </p>
</div>

<!-- Team cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
  <!-- Team Member 1 -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
    <div class="bg-gradient-to-br from-emerald-50 to-slate-50 px-6 pt-8 pb-6 flex flex-col items-center">
      <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-white shadow-md mb-4">
        <img src="https://static.vecteezy.com/system/resources/previews/002/318/271/original/user-profile-icon-free-vector.jpg" alt="Jainil Lathigara"
          class="w-full h-full object-cover">
      </div>
      <h3 class="text-lg font-bold text-slate-900">Jainil Lathigara</h3>
      <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-emerald-100 mt-2">Developer</span>
    </div>
    <div class="px-6 py-4 flex justify-center gap-3 border-t border-slate-100">
      <a href="https://github.com/Jainil2608" target="_blank"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">
        <i class="fab fa-github"></i> GitHub
      </a>
      <a href="mailto:jlathigara903@rku.ac.in"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">
        <i class="fas fa-envelope"></i> Email
      </a>
    </div>
  </div>

  <!-- Team Member 2 -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
    <div class="bg-gradient-to-br from-emerald-50 to-slate-50 px-6 pt-8 pb-6 flex flex-col items-center">
      <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-white shadow-md mb-4">
        <img src="https://static.vecteezy.com/system/resources/previews/002/318/271/original/user-profile-icon-free-vector.jpg" alt="Nisarg Vekariya"
          class="w-full h-full object-cover">
      </div>
      <h3 class="text-lg font-bold text-slate-900">Nisarg Vekariya</h3>
      <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-emerald-100 mt-2">Developer</span>
    </div>
    <div class="px-6 py-4 flex justify-center gap-3 border-t border-slate-100">
      <a href="https://github.com/Nisarg-Vekariya" target="_blank"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">
        <i class="fab fa-github"></i> GitHub
      </a>
      <a href="mailto:nvekariya347@rku.ac.in"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">
        <i class="fas fa-envelope"></i> Email
      </a>
    </div>
  </div>

  <!-- Team Member 3 -->
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
    <div class="bg-gradient-to-br from-emerald-50 to-slate-50 px-6 pt-8 pb-6 flex flex-col items-center">
      <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-white shadow-md mb-4">
        <img src="https://static.vecteezy.com/system/resources/previews/002/318/271/original/user-profile-icon-free-vector.jpg" alt="Ved Bhesaniya"
          class="w-full h-full object-cover">
      </div>
      <h3 class="text-lg font-bold text-slate-900">Ved Bhesaniya</h3>
      <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full border border-emerald-100 mt-2">Developer</span>
    </div>
    <div class="px-6 py-4 flex justify-center gap-3 border-t border-slate-100">
      <a href="https://github.com/ved1429" target="_blank"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">
        <i class="fab fa-github"></i> GitHub
      </a>
      <a href="mailto:vbhesaniya809@rku.ac.in"
        class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 px-3 py-1.5 rounded-lg transition-colors">
        <i class="fas fa-envelope"></i> Email
      </a>
    </div>
  </div>
</div>

<!-- Info sections -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <h3 class="text-base font-bold text-slate-900 mb-3">How Useful Is This Project?</h3>
    <p class="text-sm text-slate-600 leading-relaxed mb-3">
      Our Student Performance Analysis System and Project Management streamlines academic operations for college faculty. From managing student records,
      tracking attendance, and generating results, to monitoring student progress — it provides a centralized and intuitive platform.
    </p>
    <p class="text-sm text-slate-600 leading-relaxed">
      Faculty can save time, reduce paperwork, and ensure accurate performance analysis of each student, all in a few clicks.
    </p>
  </div>

  <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <h3 class="text-base font-bold text-slate-900 mb-3">Found a Bug or Issue?</h3>
    <p class="text-sm text-slate-600 leading-relaxed mb-4">
      If you encounter any issues or bugs in the website, feel free to reach out to any of the team members listed above.
    </p>
    <div class="bg-slate-50 rounded-xl border border-slate-100 px-4 py-3 text-sm text-slate-600 leading-relaxed">
      Thank you for visiting our Student Performance Analysis System and Project Management project! We appreciate your time and interest in our work.
    </div>
  </div>
</div>

<!-- Footer credit -->
<div class="text-center py-6 border-t border-slate-100">
  <p class="text-slate-700 font-semibold text-sm">KIU Student Performance Analysis System and Project Management</p>
  <p class="text-slate-400 text-xs mt-1">&copy; {{ date('Y') }} Kampala International University</p>
</div>

@endsection
