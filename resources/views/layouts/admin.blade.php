<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50 text-slate-800 overflow-x-hidden max-w-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') - N.K.D Aquatic Fish Console</title>
    <link rel="icon" type="image/jpeg" href="/images/nkd-logo.jpg">

    <!-- Google Fonts: Plus Jakarta Sans & Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex overflow-x-hidden max-w-full" x-data="{ sidebarOpen: false, sidebarFilter: '' }">

    @php
        $admLogo = \App\Models\StoreSetting::get('store_logo', '/images/nkd-logo.jpg');
        $admName = \App\Models\StoreSetting::get('store_name', 'N.K.D Aquatic Fish');
        $admAddress = \App\Models\StoreSetting::get('store_address', 'Alipurduar, West Bengal • Pin 736207');
        $pendingCount = \App\Models\Order::where('order_status', 'pending')->count();
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen"
         x-cloak
         x-transition:enter="transition-opacity ease-linear duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/65 backdrop-blur-xs lg:hidden"></div>

    <!-- Admin Left Sliding Sidebar Navigation -->
    <aside class="fixed inset-y-0 left-0 z-50 w-72 sm:w-64 bg-white border-r border-slate-200/90 flex flex-col justify-between transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-xs lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
        
        <div class="flex flex-col flex-1 min-h-0">
            <!-- Admin Dashboard Brand Header -->
            <div class="h-16 px-4 flex items-center justify-between border-b border-slate-100 bg-gradient-to-r from-emerald-50/60 to-white flex-shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <img src="{{ $admLogo }}" alt="{{ $admName }}" onerror="this.src='/images/nkd-logo.jpg'" class="w-10 h-10 rounded-full object-cover border-2 border-emerald-500 shadow-xs flex-shrink-0">
                    <div class="min-w-0">
                        <div class="font-extrabold text-sm text-slate-900 font-heading leading-tight truncate">{{ $admName }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">অ্যাডমিন ড্যাশবোর্ড</div>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-500 hover:text-rose-600 flex items-center justify-center text-lg font-bold transition">
                    &times;
                </button>
            </div>

            <!-- Quick Add Product Button in Drawer -->
            <div class="p-3 pb-2 border-b border-slate-100 bg-slate-50/70 flex-shrink-0 space-y-2">
                <a href="{{ route('admin.products.create') }}"
                   class="w-full bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-extrabold text-xs py-2.5 px-3 rounded-xl shadow-sm shadow-emerald-600/20 flex items-center justify-center gap-2 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>+ নতুন প্রোডাক্ট আপলোড</span>
                </a>

                <!-- Left Sidebar Search Bar -->
                <div class="relative">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text"
                           x-model="sidebarFilter"
                           placeholder="মেনু সেকশন খুঁজুন..."
                           class="w-full bg-white text-slate-900 placeholder:text-slate-400 pl-8 pr-7 py-1.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/20 text-xs transition outline-hidden">
                    <button type="button" 
                            x-show="sidebarFilter" 
                            @click="sidebarFilter = ''" 
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-bold leading-none">
                        &times;
                    </button>
                </div>
            </div>

            <!-- Section-by-Section Navigation Links -->
            <nav class="flex-1 p-3 space-y-1 text-xs font-semibold overflow-y-auto">
                
                <div class="px-3 pt-1 pb-1 text-[10px] uppercase font-bold text-slate-400 tracking-wider">প্রধান সেকশন (Main)</div>

                <!-- 1. Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   x-show="!sidebarFilter || 'dashboard overview analytics ড্যাশবোর্ড'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">📊</span>
                    <span>ড্যাশবোর্ড (Dashboard)</span>
                </a>

                <!-- 2. Products -->
                <a href="{{ route('admin.products.index') }}"
                   x-show="!sidebarFilter || 'products items fish create edit crud প্রোডাক্ট মাছ'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">🐟</span>
                        <span>প্রোডাক্টস (Products)</span>
                    </div>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-bold">CRUD</span>
                </a>

                <!-- 3. Categories -->
                <a href="{{ route('admin.categories.index') }}"
                   x-show="!sidebarFilter || 'categories tags collections crud ক্যাটাগরি'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">🗂️</span>
                    <span>ক্যাটাগরি (Categories)</span>
                </a>

                <!-- 4. Orders -->
                <a href="{{ route('admin.orders.index') }}"
                   x-show="!sidebarFilter || 'orders sales whatsapp customers billing অর্ডার'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">🛒</span>
                        <span>অর্ডারস (Orders)</span>
                    </div>
                    @if($pendingCount > 0)
                        <span class="bg-amber-400 text-slate-950 font-black text-[10px] px-2 py-0.5 rounded-full animate-pulse">{{ $pendingCount }}</span>
                    @endif
                </a>

                <!-- 5. Customers -->
                <a href="{{ route('admin.customers.index') }}"
                   x-show="!sidebarFilter || 'customers users clients accounts কাস্টমার'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.customers.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.customers.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">👥</span>
                    <span>কাস্টমারস (Customers)</span>
                </a>

                <div class="px-3 pt-3 pb-1 text-[10px] uppercase font-bold text-slate-400 tracking-wider">স্টোর ও সেটিংস (Store)</div>

                <!-- 6. Banners & Website Content -->
                <a href="{{ route('admin.banners.index') }}"
                   x-show="!sidebarFilter || 'banners hero slides website content text ব্যানার'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.banners.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.banners.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">🖼️</span>
                    <span>ব্যানার ও কন্টেন্ট (Banners)</span>
                </a>

                <!-- 7. Coupons & Discounts -->
                <a href="{{ route('admin.coupons.index') }}"
                   x-show="!sidebarFilter || 'coupons discounts offers promo কুপন অফার'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.coupons.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.coupons.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">🏷️</span>
                    <span>কুপন ও ডিসকাউন্ট (Coupons)</span>
                </a>

                <!-- 8. Payments -->
                <a href="{{ route('admin.payments.index') }}"
                   x-show="!sidebarFilter || 'payments transactions cod razorpay পেমেন্ট'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.payments.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.payments.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">💳</span>
                    <span>পেমেন্টস (Payments)</span>
                </a>

                <!-- 9. Inventory -->
                <a href="{{ route('admin.inventory.index') }}"
                   x-show="!sidebarFilter || 'inventory stock logs স্টক ইনভেন্টরি'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.inventory.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.inventory.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">📦</span>
                    <span>স্টক ম্যানেজমেন্ট (Stock)</span>
                </a>

                <!-- 10. Delivery Zones -->
                <a href="{{ route('admin.delivery.index') }}"
                   x-show="!sidebarFilter || 'delivery pincode slots ডেলিভারি পিনকোড'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.delivery.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.delivery.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">🚚</span>
                    <span>ডেলিভারি জোন (Delivery)</span>
                </a>

                <!-- 11. Reports -->
                <a href="{{ route('admin.reports.index') }}"
                   x-show="!sidebarFilter || 'reports csv export analytics statements রিপোর্ট'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">📈</span>
                    <span>রিপোর্টস (Reports & CSV)</span>
                </a>

                <!-- 12. Website Settings -->
                <a href="{{ route('admin.settings.index') }}"
                   x-show="!sidebarFilter || 'settings configuration logo address phone whatsapp general সেটিংস'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">⚙️</span>
                    <span>ওয়েবসাইট সেটিংস (Settings)</span>
                </a>

                <!-- 13. Staff & Access -->
                <a href="{{ route('admin.staff.index') }}"
                   x-show="!sidebarFilter || 'staff admin users roles স্টাফ'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.staff.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <span class="w-6 h-6 rounded-lg {{ request()->routeIs('admin.staff.*') ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-xs">🛡️</span>
                    <span>স্টাফ ও অ্যাক্সেস (Staff)</span>
                </a>

            </nav>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-slate-100 bg-slate-50/80 space-y-2 flex-shrink-0">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between text-xs font-bold text-emerald-700 hover:text-emerald-800 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200/80 transition">
                <span class="flex items-center gap-1.5">
                    <span>🌐</span> লাইভ ওয়েবসাইট দেখুন
                </span>
                <span>↗</span>
            </a>

            <div class="flex items-center justify-between pt-1 px-1">
                <div class="flex items-center gap-2.5 text-xs min-w-0">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center border border-emerald-300 flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="truncate">
                        <div class="font-bold text-slate-800 text-xs truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] text-slate-400">Super Admin</div>
                    </div>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-rose-600 text-xs px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-rose-50 hover:border-rose-200 font-bold transition" title="Sign Out">
                        লগআউট
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 lg:pl-64 flex flex-col min-h-screen w-full max-w-full overflow-x-hidden pb-16 lg:pb-0">
        
        <!-- Mobile-First Admin Top Navigation Bar -->
        <header class="h-14 sm:h-16 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-3 sm:px-6 flex items-center justify-between sticky top-0 z-30 shadow-2xs gap-2">
            <div class="flex items-center gap-2.5 min-w-0 flex-1">
                <!-- Left Sliding Menu Trigger Button -->
                <button type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden inline-flex items-center gap-1.5 text-slate-700 hover:text-emerald-700 bg-slate-100 hover:bg-emerald-50 border border-slate-200/80 px-2.5 py-2 rounded-xl transition active:scale-95 cursor-pointer flex-shrink-0"
                        aria-label="Open Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="text-xs font-extrabold">মেনু</span>
                </button>

                <!-- Current Section Title on Mobile & Desktop -->
                <div class="min-w-0">
                    <h2 class="text-sm sm:text-base font-extrabold text-slate-900 font-heading truncate">
                        @yield('admin_title', 'ড্যাশবোর্ড')
                    </h2>
                </div>
            </div>

            <!-- Top Quick Actions -->
            <div class="flex items-center gap-2 sm:gap-3 text-xs flex-shrink-0">
                <a href="{{ route('admin.products.create') }}"
                   class="inline-flex items-center gap-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] sm:text-xs px-2.5 sm:px-3.5 py-2 rounded-xl shadow-xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    <span>প্রোডাক্ট আপলোড</span>
                </a>

                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}"
                   class="relative p-2 rounded-xl bg-slate-100 text-slate-700 hover:text-slate-900 hover:bg-slate-200/70 transition"
                   title="Pending Orders">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @if($pendingCount > 0)
                        <span class="absolute -top-1 -right-1 bg-rose-600 text-white text-[9px] font-black w-4 h-4 rounded-full flex items-center justify-center ring-2 ring-white">{{ $pendingCount }}</span>
                    @endif
                </a>
            </div>
        </header>

        <!-- Section Quick Switcher Pill Strip (Scrollable on Mobile for fast section-by-section workflow) -->
        <div class="bg-white border-b border-slate-200/70 px-3 sm:px-6 py-2 overflow-x-auto scrollbar-none">
            <div class="flex items-center gap-1.5 text-[11px] font-bold whitespace-nowrap">
                <a href="{{ route('admin.dashboard') }}"
                   class="px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-900 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    <span>📊</span> <span>ড্যাশবোর্ড</span>
                </a>
                <a href="{{ route('admin.products.index') }}"
                   class="px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 {{ request()->routeIs('admin.products.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    <span>🐟</span> <span>প্রোডাক্টস</span>
                </a>
                <a href="{{ route('admin.categories.index') }}"
                   class="px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    <span>🗂️</span> <span>ক্যাটাগরি</span>
                </a>
                <a href="{{ route('admin.orders.index') }}"
                   class="px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    <span>🛒</span> <span>অর্ডারস</span>
                    @if($pendingCount > 0)
                        <span class="bg-amber-400 text-slate-950 text-[9px] font-black px-1.5 py-0.2 rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.banners.index') }}"
                   class="px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 {{ request()->routeIs('admin.banners.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    <span>🖼️</span> <span>ব্যানার</span>
                </a>
                <a href="{{ route('admin.customers.index') }}"
                   class="px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 {{ request()->routeIs('admin.customers.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    <span>👥</span> <span>কাস্টমার</span>
                </a>
                <a href="{{ route('admin.settings.index') }}"
                   class="px-3 py-1.5 rounded-xl transition flex items-center gap-1.5 {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-600 text-white shadow-2xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70' }}">
                    <span>⚙️</span> <span>সেটিংস</span>
                </a>
            </div>
        </div>

        <!-- Flash Message Notification -->
        @if(session('success') || session('error') || session('status') || $errors->any())
            <div class="px-3 sm:px-6 pt-3 space-y-2">
                @if(session('success'))
                    <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-xs flex items-center justify-between shadow-xs">
                        <span class="font-bold flex items-center gap-2"><span>✅</span> {{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="p-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs flex items-center justify-between shadow-xs">
                        <span class="font-bold flex items-center gap-2"><span>⚠️</span> {{ session('error') }}</span>
                    </div>
                @endif
                @if(session('status'))
                    <div class="p-3 bg-blue-50 border border-blue-200 text-blue-800 rounded-2xl text-xs flex items-center justify-between shadow-xs">
                        <span class="font-bold flex items-center gap-2"><span>ℹ️</span> {{ session('status') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="p-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-xs space-y-1 shadow-xs">
                        <div class="font-bold flex items-center gap-1.5"><span>⚠️</span> অনুগ্রহ করে নিচের তথ্যগুলো চেক করুন:</div>
                        <ul class="list-disc list-inside text-[11px] space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif

        <!-- Main Body -->
        <main class="flex-1 p-3 sm:p-6 space-y-5 max-w-full overflow-x-hidden">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="py-3 border-t border-slate-200/80 px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-1 text-[11px] text-slate-500 bg-white">
            <span>{{ $admName }} Admin Management Suite</span>
            <span class="truncate">{{ $admAddress }}</span>
        </footer>

    </div>

    <!-- Mobile Bottom Quick Action Bar for Admin -->
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-slate-200 shadow-2xl px-2 py-1.5">
        <div class="grid grid-cols-5 gap-1 max-w-md mx-auto text-[10px] font-bold">
            <button type="button" @click="sidebarOpen = true" class="flex flex-col items-center justify-center py-1 rounded-xl text-slate-600 hover:text-emerald-600">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>মেনু</span>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center justify-center py-1 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'text-emerald-600 bg-emerald-50/70' : 'text-slate-600' }}">
                <span class="text-base leading-none mb-0.5">📊</span>
                <span>ড্যাশবোর্ড</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="flex flex-col items-center justify-center py-1 rounded-xl bg-emerald-600 text-white shadow-sm">
                <span class="text-base leading-none mb-0.5">➕</span>
                <span>আপলোড</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex flex-col items-center justify-center py-1 rounded-xl {{ request()->routeIs('admin.products.index') ? 'text-emerald-600 bg-emerald-50/70' : 'text-slate-600' }}">
                <span class="text-base leading-none mb-0.5">🐟</span>
                <span>প্রোডাক্ট</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex flex-col items-center justify-center py-1 rounded-xl relative {{ request()->routeIs('admin.orders.*') ? 'text-emerald-600 bg-emerald-50/70' : 'text-slate-600' }}">
                <span class="text-base leading-none mb-0.5">🛒</span>
                <span>অর্ডার</span>
                @if($pendingCount > 0)
                    <span class="absolute top-0.5 right-3 bg-rose-600 text-white text-[8px] font-black w-3.5 h-3.5 rounded-full flex items-center justify-center">{{ $pendingCount }}</span>
                @endif
            </a>
        </div>
    </nav>

    @stack('scripts')
</body>
</html>
