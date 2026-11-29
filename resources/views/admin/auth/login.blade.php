<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - N.K.D Aquatic Fish</title>
    <link rel="icon" type="image/jpeg" href="{{ \App\Models\StoreSetting::get('store_logo', '/images/nkd-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        .font-heading { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-4 bg-gradient-to-br from-slate-950 via-slate-900 to-emerald-950 text-slate-100 antialiased relative overflow-hidden">

    <!-- Background Glows -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="w-full max-w-md relative z-10">

        <!-- Logo & Brand Header -->
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center mb-3 group">
                <img src="{{ \App\Models\StoreSetting::get('store_logo', '/images/nkd-logo.jpg') }}" 
                     alt="N.K.D Aquatic Fish" 
                     class="w-20 h-20 rounded-2xl object-cover border-2 border-emerald-500/60 shadow-xl shadow-emerald-500/20 group-hover:scale-105 transition duration-300">
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white font-heading tracking-tight">
                {{ \App\Models\StoreSetting::get('store_name', 'N.K.D Aquatic Fish') }}
            </h1>
            <p class="text-xs uppercase tracking-widest text-emerald-400 font-bold mt-1">
                Admin Management Console
            </p>
        </div>

        <!-- Login Card -->
        <div class="bg-slate-900/90 backdrop-blur-xl border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl shadow-black/60 relative">

            <div class="mb-6 text-center">
                <h2 class="text-lg font-bold text-white">Administrator Sign In</h2>
                <p class="text-xs text-slate-400 mt-1">Enter your admin credentials to access the console</p>
            </div>

            <!-- Error Alerts -->
            @if(session('error'))
                <div class="mb-5 p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="mb-5 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs flex items-center gap-2">
                    <svg class="w-4 h-4 flex-shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4" x-data="{ showPass: false }">
                @csrf

                <!-- Username Field -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5" for="username">
                        Admin Username / ID
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </span>
                        <input type="text"
                               name="username"
                               id="username"
                               value="{{ old('username', 'admin12345') }}"
                               placeholder="e.g. admin12345"
                               required
                               autocomplete="username"
                               autofocus
                               class="w-full bg-slate-950/70 border border-slate-700/80 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white placeholder:text-slate-500 focus:outline-hidden focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5" for="password">
                        Password
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-500 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input :type="showPass ? 'text' : 'password'"
                               name="password"
                               id="password"
                               placeholder="admin123"
                               required
                               autocomplete="current-password"
                               class="w-full bg-slate-950/70 border border-slate-700/80 rounded-xl pl-10 pr-10 py-2.5 text-sm text-white placeholder:text-slate-500 focus:outline-hidden focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition">
                        <button type="button"
                                @click="showPass = !showPass"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-200">
                            <span x-text="showPass ? '🙈' : '👁️'" class="text-xs"></span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-400 hover:text-slate-300">
                        <input type="checkbox" name="remember" value="1" checked class="w-4 h-4 rounded border-slate-700 bg-slate-800 text-emerald-600 focus:ring-emerald-500/30">
                        <span>Remember session</span>
                    </label>
                    <span class="text-slate-500 text-[11px]">Secure SSL 256-bit</span>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full mt-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-sm py-3 px-4 rounded-xl shadow-lg shadow-emerald-600/30 hover:shadow-emerald-600/40 active:scale-[0.99] transition duration-150 flex items-center justify-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    <span>Sign In to Admin Dashboard</span>
                </button>
            </form>

            <!-- Default Credentials Quick Info Box -->
            <div class="mt-6 pt-5 border-t border-slate-800">
                <div class="bg-emerald-950/40 border border-emerald-500/30 rounded-2xl p-3.5 text-xs">
                    <div class="flex items-center gap-2 font-bold text-emerald-400 mb-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Admin Access Credentials:</span>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-[11px] font-mono mt-1">
                        <div class="bg-slate-900/80 p-1.5 rounded-lg border border-slate-800">
                            <span class="text-slate-400 block text-[9px] uppercase font-sans">Username</span>
                            <span class="text-white font-bold select-all">admin12345</span>
                        </div>
                        <div class="bg-slate-900/80 p-1.5 rounded-lg border border-slate-800">
                            <span class="text-slate-400 block text-[9px] uppercase font-sans">Password</span>
                            <span class="text-white font-bold select-all">admin123</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Back to Store Link -->
        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-400 hover:text-emerald-400 transition inline-flex items-center gap-1.5">
                <span>&larr;</span>
                <span>Return to Storefront</span>
            </a>
        </div>

    </div>

</body>
</html>
