<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Student Performance Analysis System and Project Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-pattern {
            background-color: #0f172a;
            background-image: radial-gradient(circle at 20% 50%, rgba(34,197,94,0.08) 0%, transparent 60%),
                              radial-gradient(circle at 80% 20%, rgba(99,102,241,0.08) 0%, transparent 50%);
        }
    </style>
</head>

<body class="min-h-screen flex">

    {{-- ── Left Panel ── --}}
    <div class="hidden lg:flex w-1/2 bg-pattern flex-col items-center justify-center p-16 relative overflow-hidden">
        {{-- Decorative blobs --}}
        <div class="absolute top-20 left-10 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-48 h-48 bg-indigo-500/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 text-center">
            <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center mx-auto mb-8 shadow-2xl shadow-emerald-900/50">
                <i class="fas fa-graduation-cap text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-extrabold text-white leading-tight mb-4">
                Student Performance<br>Analysis System<br>and Project Management
            </h1>
            <p class="text-slate-400 text-base max-w-xs mx-auto leading-relaxed">
                Manage students, track results, monitor attendance — all in one place.
            </p>

            <div class="mt-12 grid grid-cols-3 gap-6 text-center">
                <div>
                    <p class="text-2xl font-extrabold text-white">100%</p>
                    <p class="text-slate-500 text-xs mt-1">Secure</p>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-white">9+</p>
                    <p class="text-slate-500 text-xs mt-1">Analytics</p>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-white">Fast</p>
                    <p class="text-slate-500 text-xs mt-1">& Reliable</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Right Panel (Form) ── --}}
    <div class="flex-1 flex items-center justify-center bg-slate-50 p-8">
        <div class="w-full max-w-sm">

            {{-- Mobile brand --}}
            <div class="flex items-center gap-3 mb-10 lg:hidden">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center">
                    <i class="fas fa-graduation-cap text-white"></i>
                </div>
                <span class="font-bold text-slate-800">Student Performance Analysis System and Project Management</span>
            </div>

            <h2 class="text-2xl font-extrabold text-slate-900 mb-1">Welcome back</h2>
            <p class="text-slate-400 text-sm mb-8">Sign in to your admin account to continue.</p>

            @if($errors->any())
            <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6">
                <i class="fas fa-circle-exclamation mt-0.5 flex-shrink-0"></i>
                <ul class="text-sm space-y-0.5">
                    @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ url('/login') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Email Address</label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-sm"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email"
                            class="w-full pl-11 pr-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-700 bg-white focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition placeholder:text-slate-300"
                            placeholder="you@example.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-sm"></i>
                        <input type="password" name="password" id="password" required autocomplete="current-password"
                            class="w-full pl-11 pr-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-700 bg-white focus:outline-none focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 transition placeholder:text-slate-300"
                            placeholder="••••••••">
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-slate-500 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold py-3 px-4 rounded-xl transition-colors flex items-center justify-center gap-2 shadow-lg shadow-emerald-600/20">
                    <i class="fas fa-right-to-bracket text-sm"></i>
                    Sign In
                </button>

                <div class="flex items-start gap-2 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3 rounded-xl">
                    <i class="fas fa-circle-info mt-0.5 flex-shrink-0 text-sm"></i>
                    <p class="text-xs leading-relaxed">If you're unsure about your credentials, check your email for login details.</p>
                </div>
            </form>

            <p class="text-slate-400 text-xs text-center mt-8">© {{ date('Y') }} KIU Student Performance Analysis System and Project Management</p>
        </div>
    </div>

</body>
</html>
