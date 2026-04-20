<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin — Student Performance Analysis System and Project Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>

  <!-- SweetAlert2 -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'sans-serif'],
          },
          colors: {
            brand: {
              50:  '#f0fdf4',
              100: '#dcfce7',
              200: '#bbf7d0',
              300: '#86efac',
              400: '#4ade80',
              500: '#22c55e',
              600: '#16a34a',
              700: '#15803d',
              800: '#166534',
              900: '#14532d',
            }
          }
        }
      }
    }
  </script>

  <style>
    * { font-family: 'Plus Jakarta Sans', sans-serif; }

    /* ── Sidebar ── */
    #sidebar {
      background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
    }

    #sidebar::-webkit-scrollbar { width: 4px; }
    #sidebar::-webkit-scrollbar-track { background: transparent; }
    #sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.15); border-radius: 2px; }

    .nav-item {
      position: relative;
      transition: all 0.2s ease;
    }

    .nav-item::before {
      content: '';
      position: absolute;
      left: 0; top: 50%;
      transform: translateY(-50%);
      width: 3px; height: 0;
      background: #22c55e;
      border-radius: 0 2px 2px 0;
      transition: height 0.2s ease;
    }

    .nav-item:hover::before,
    .nav-item.active::before { height: 60%; }

    .nav-item:hover {
      background: rgba(255,255,255,.06);
      transform: translateX(2px);
    }

    .nav-item.active {
      background: rgba(34,197,94,.12);
      color: #4ade80;
    }

    .nav-item.active .nav-icon { color: #4ade80; }
    .nav-item:hover .nav-icon { color: #86efac; }

    /* Tooltip for collapsed sidebar */
    .nav-item .tooltip {
      position: absolute;
      left: calc(100% + 12px);
      top: 50%;
      transform: translateY(-50%);
      background: #1e293b;
      color: #e2e8f0;
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 500;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.15s;
      z-index: 60;
      border: 1px solid rgba(255,255,255,.08);
      box-shadow: 0 4px 12px rgba(0,0,0,.3);
    }
    .nav-item .tooltip::before {
      content: '';
      position: absolute;
      right: 100%; top: 50%;
      transform: translateY(-50%);
      border: 5px solid transparent;
      border-right-color: #1e293b;
    }
    #sidebar.w-16 .nav-item:hover .tooltip { opacity: 1; }

    /* ── Loader ── */
    @keyframes spin { to { transform: rotate(360deg); } }
    @keyframes spin-reverse { to { transform: rotate(-360deg); } }
    .animate-spin-custom { animation: spin 0.9s linear infinite; }
    .animate-spin-reverse { animation: spin-reverse 1.1s linear infinite; }

    @keyframes dot-pulse {
      0%, 100% { opacity: 0.2; }
      50% { opacity: 1; }
    }
    .loading-dots span { animation: dot-pulse 1.4s infinite; }
    .loading-dots span:nth-child(1) { animation-delay: 0.0s; }
    .loading-dots span:nth-child(2) { animation-delay: 0.2s; }
    .loading-dots span:nth-child(3) { animation-delay: 0.4s; }

    /* ── Cards ── */
    .stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .stat-card:hover { transform: translateY(-2px); }

    /* ── Tables ── */
    table thead th { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }

    /* ── Scrollbar (main) ── */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: #f1f5f9; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

    /* ── SweetAlert overrides ── */
    .swal2-popup { border-radius: 16px !important; border: 1px solid #e2e8f0 !important; }
    .swal2-title { color: #0f172a !important; font-family: 'Plus Jakarta Sans', sans-serif !important; font-weight: 700 !important; }
    .swal2-confirm { background: #16a34a !important; border-radius: 8px !important; font-weight: 600 !important; }
    .swal2-cancel { border-radius: 8px !important; font-weight: 600 !important; }

    /* ── Topbar shadow ── */
    #topbar { box-shadow: 0 1px 0 #e2e8f0; }

    /* ── Page content fade-in ── */
    #page-content { animation: fadeIn 0.25s ease; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }

    /* ── Badge ── */
    .badge { display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 99px; font-size: 11px; font-weight: 600; }

    /* ── Sidebar collapsed ── */
    #sidebar.w-16 .nav-item { justify-content: center; padding: 0.7rem; }
    #sidebar.w-16 .nav-item:hover { transform: none; }
  </style>

  <script src="{{ asset('assets/js/modals.js') }}"></script>

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const mainContent = document.getElementById('main-content');
      const logoText = document.getElementById('logo-text');
      const logoIcon = document.getElementById('logo-icon');

      sidebar.classList.toggle('w-64');
      sidebar.classList.toggle('w-16');
      mainContent.classList.toggle('ml-64');
      mainContent.classList.toggle('ml-16');

      sidebar.querySelectorAll('.link-text').forEach(el => {
        el.classList.toggle('hidden');
        el.classList.toggle('block');
      });

      if (logoText) logoText.classList.toggle('hidden');
    }

    function updateActiveNav(url) {
      document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
        if (item.href && item.href === url) item.classList.add('active');
      });
    }

    window.addEventListener('DOMContentLoaded', () => updateActiveNav(window.location.href));
  </script>
</head>

<body class="bg-slate-50 text-slate-800 flex min-h-screen">

  <!-- Loading Overlay -->
  <div id="loading-indicator" class="fixed inset-0 bg-white/80 backdrop-blur-sm flex items-center justify-center z-50 hidden">
    <div class="flex flex-col items-center gap-4">
      <div class="relative w-14 h-14">
        <div class="absolute inset-0 border-4 border-emerald-500 border-t-transparent rounded-full animate-spin-custom"></div>
        <div class="absolute inset-1.5 border-4 border-emerald-200 border-b-transparent rounded-full animate-spin-reverse"></div>
      </div>
      <p class="text-slate-600 font-medium text-sm">Loading<span class="loading-dots"><span>.</span><span>.</span><span>.</span></span></p>
    </div>
  </div>

  <!-- ═══════════════ SIDEBAR ═══════════════ -->
  <aside id="sidebar"
    class="fixed top-0 left-0 h-full w-64 z-20 flex flex-col transition-all duration-300 overflow-y-auto overflow-x-hidden">

    <!-- Brand -->
    <div class="flex items-center gap-3 px-5 py-5 border-b border-white/8">
      <div id="logo-icon" class="w-9 h-9 rounded-xl bg-emerald-500 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-graduation-cap text-white text-sm"></i>
      </div>
      <div id="logo-text" class="block">
        <p class="text-white font-bold text-sm leading-tight">Student Performance</p>
        <p class="text-slate-400 text-xs">Analysis System and</p>
        <p class="text-slate-400 text-xs">Project Management</p>
      </div>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-3 py-4 space-y-1">

      <p class="link-text block text-slate-500 text-xs font-semibold uppercase tracking-widest px-3 pb-2">Main Menu</p>

      <a href="{{ route('admin.dashboard') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-house-chimney w-5 text-center text-slate-400"></i>
        <span class="link-text block">Dashboard</span>
        <span class="tooltip">Dashboard</span>
      </a>

      <a href="{{ route('admin.students') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-user-graduate w-5 text-center text-slate-400"></i>
        <span class="link-text block">Students</span>
        <span class="tooltip">Students</span>
      </a>

      <a href="{{ route('admin.courses.index') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-book w-5 text-center text-slate-400"></i>
        <span class="link-text block">Courses</span>
        <span class="tooltip">Courses</span>
      </a>

      <a href="{{ route('admin.basicinfo') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-id-card w-5 text-center text-slate-400"></i>
        <span class="link-text block">Basic Info</span>
        <span class="tooltip">Basic Info</span>
      </a>

      <a href="{{ route('admin.results') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-chart-bar w-5 text-center text-slate-400"></i>
        <span class="link-text block">Results</span>
        <span class="tooltip">Results</span>
      </a>

      <a href="{{ route('admin.analytics') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-chart-pie w-5 text-center text-slate-400"></i>
        <span class="link-text block">Analytics</span>
        <span class="tooltip">Analytics</span>
      </a>

      <a href="{{ route('admin.report') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-file-chart-column w-5 text-center text-slate-400"></i>
        <span class="link-text block">Student Report</span>
        <span class="tooltip">Student Report</span>
      </a>

      <a href="{{ route('admin.contacts') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-address-book w-5 text-center text-slate-400"></i>
        <span class="link-text block">Contacts</span>
        <span class="tooltip">Contacts</span>
      </a>

      @auth
      @if(auth()->user()->role === 'super_admin')

      <div class="pt-3">
        <p class="link-text block text-slate-500 text-xs font-semibold uppercase tracking-widest px-3 pb-2">Admin</p>
      </div>

      <a href="{{ route('admin.users.index') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-users-gear w-5 text-center text-slate-400"></i>
        <span class="link-text block">Manage Admins</span>
        <span class="tooltip">Manage Admins</span>
      </a>

      <a href="{{ route('admin.staff.index') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-chalkboard-teacher w-5 text-center text-slate-400"></i>
        <span class="link-text block">Manage Staff</span>
        <span class="tooltip">Manage Staff</span>
      </a>

      <a href="{{ route('admin.export') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-file-arrow-down w-5 text-center text-slate-400"></i>
        <span class="link-text block">Export / Import</span>
        <span class="tooltip">Export / Import</span>
      </a>

      @endif
      @endauth

      <a href="{{ route('admin.password.reset') }}"
        class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-300 font-medium text-sm">
        <i class="nav-icon fas fa-lock w-5 text-center text-slate-400"></i>
        <span class="link-text block">Reset Password</span>
        <span class="tooltip">Reset Password</span>
      </a>


    </nav>

    <!-- User + Logout -->
    <div class="px-3 py-4 border-t border-white/8">
      <div class="flex items-center gap-3 px-3 py-2 mb-2 rounded-xl bg-white/5">
        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
          {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
        </div>
        <div class="link-text block min-w-0">
          <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
          <p class="text-slate-400 text-xs truncate">{{ auth()->user()->email ?? '' }}</p>
        </div>
      </div>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit"
          class="nav-item w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-400 hover:text-red-400 font-medium text-sm transition-colors">
          <i class="fas fa-right-from-bracket w-5 text-center"></i>
          <span class="link-text block">Logout</span>
        </button>
      </form>
      <p class="link-text block text-slate-600 text-xs text-center mt-3">© {{ date('Y') }} KIU SMS</p>
    </div>
  </aside>

  <!-- ═══════════════ MAIN CONTENT ═══════════════ -->
  <div id="main-content" class="flex-1 ml-64 transition-all duration-300 flex flex-col min-h-screen">

    <!-- Top Bar -->
    @unless(View::hasSection('hide-header'))
    <header id="topbar" class="sticky top-0 z-10 bg-white px-8 py-4 flex items-center justify-between">
      <!-- Left: Toggle + Breadcrumb -->
      <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()"
          class="w-9 h-9 rounded-xl border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-slate-700 transition-colors">
          <i class="fas fa-bars text-sm"></i>
        </button>
        <div>
          <h1 class="text-slate-900 font-bold text-lg leading-none">Student Performance Analysis System and Project Management</h1>
          <p class="text-slate-400 text-xs mt-0.5">{{ now()->format('l, d M Y') }}</p>
        </div>
      </div>

      <!-- Right: User -->
      <div class="flex items-center gap-3">
        <div class="text-right hidden sm:block">
          <p class="text-slate-800 font-semibold text-sm">{{ auth()->user()->name ?? 'Admin' }}</p>
          <p class="text-slate-400 text-xs">{{ auth()->user()->email ?? '' }}</p>
        </div>
        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white font-bold text-sm">
          {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
        </div>
      </div>
    </header>
    @endunless

    <!-- Page Content -->
    <main class="flex-1 px-8 py-6">
      <div id="page-content">
        @yield('content')
      </div>
    </main>

  </div>

  @stack('scripts')

  <script>
    function showLoader() {
      document.getElementById('loading-indicator').classList.remove('hidden');
    }
    function hideLoader() {
      document.getElementById('loading-indicator').classList.add('hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
      hideLoader();

      // Show loader on form submit (but not GET forms like filters)
      document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(form => {
        form.addEventListener('submit', showLoader);
      });
    });

    const Toast = Swal.mixin({
      background: '#ffffff',
      color: '#0f172a',
      confirmButtonColor: '#16a34a',
      cancelButtonColor: '#94a3b8',
      toast: true,
      position: 'top-end',
      showConfirmButton: false,
      timer: 3500,
      timerProgressBar: true,
      didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
      }
    });

    document.addEventListener('DOMContentLoaded', function () {
      @if(Session::has('success'))
        Toast.fire({ icon: 'success', title: '{{ Session::get("success") }}', iconColor: '#22c55e' });
      @endif
      @if(Session::has('error'))
        Toast.fire({ icon: 'error', title: '{{ Session::get("error") }}', iconColor: '#ef4444' });
      @endif
      @if($errors->any())
        Toast.fire({
          icon: 'error',
          title: 'Please fix the errors in the form',
          text: `@foreach ($errors->all() as $error)• {{ $error }} @endforeach`
        });
      @endif
    });
  </script>

</body>
</html>
