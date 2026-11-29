<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50 text-slate-800">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>
    @stack('styles')
</head>
<body class="min-h-full bg-slate-50 text-slate-800 antialiased flex" x-data="{ sidebarOpen: false, sidebarFilter: '' }">

    @php
        $admLogo = \App\Models\StoreSetting::get('store_logo', '/images/nkd-logo.jpg');
        $admName = \App\Models\StoreSetting::get('store_name', 'N.K.D Aquatic Fish');
        $admAddress = \App\Models\StoreSetting::get('store_address', 'Alipurduar, West Bengal • Pin 736207');
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen"
         x-cloak
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden"></div>

    <!-- Admin Sidebar Navigation -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between transition-transform duration-300 shadow-xs lg:translate-x-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
        
        <div>
            <!-- Admin Dashboard Brand Header -->
            <div class="h-16 px-5 flex items-center justify-between border-b border-slate-100 bg-white">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ $admLogo }}" alt="{{ $admName }}" class="w-10 h-10 rounded-full object-cover border-2 border-emerald-500 shadow-xs flex-shrink-0">
                    <div class="min-w-0">
                        <div class="font-extrabold text-sm text-slate-900 font-heading leading-tight truncate">{{ $admName }}</div>
                        <div class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Admin Dashboard</div>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600 text-lg">&times;</button>
            </div>

            <!-- Left Sidebar Search Bar -->
            <div class="p-3 border-b border-slate-100 bg-slate-50/50">
                <div class="relative">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="text"
                           x-model="sidebarFilter"
                           placeholder="Search admin menu..."
                           class="w-full bg-white text-slate-900 placeholder:text-slate-400 pl-8 pr-7 py-1.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500/20 text-xs transition outline-hidden">
                    <button type="button" 
                            x-show="sidebarFilter" 
                            @click="sidebarFilter = ''" 
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-xs font-bold leading-none">
                        &times;
                    </button>
                </div>
            </div>

            <!-- Recommended Navigation Links -->
            <nav class="p-3 space-y-1 text-xs font-semibold overflow-y-auto max-h-[calc(100vh-190px)] scrollbar-none">
                
                <!-- 1. Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                   x-show="!sidebarFilter || 'dashboard overview analytics'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.dashboard') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span>Dashboard</span>
                </a>

                <!-- 2. Products -->
                <a href="{{ route('admin.products.index') }}"
                   x-show="!sidebarFilter || 'products items fish create edit crud'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.products.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.products.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span>Products (CRUD)</span>
                </a>

                <!-- 3. Categories -->
                <a href="{{ route('admin.categories.index') }}"
                   x-show="!sidebarFilter || 'categories tags collections crud'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.categories.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <span>Categories (CRUD)</span>
                </a>

                <!-- 4. Orders -->
                <a href="{{ route('admin.orders.index') }}"
                   x-show="!sidebarFilter || 'orders sales whatsapp customers billing'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center justify-between px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-4 h-4 {{ request()->routeIs('admin.orders.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Orders (CRUD)</span>
                    </div>
                    @php $pendingCount = \App\Models\Order::where('order_status', 'pending')->count(); @endphp
                    @if($pendingCount > 0)
                        <span class="bg-amber-400 text-slate-950 font-black text-[10px] px-1.5 py-0.2 rounded-full">{{ $pendingCount }}</span>
                    @endif
                </a>

                <!-- 5. Customers -->
                <a href="{{ route('admin.customers.index') }}"
                   x-show="!sidebarFilter || 'customers users clients accounts'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.customers.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.customers.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span>Customers</span>
                </a>

                <!-- 6. Payments -->
                <a href="{{ route('admin.payments.index') }}"
                   x-show="!sidebarFilter || 'payments transactions cod razorpay'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.payments.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.payments.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span>Payments</span>
                </a>

                <!-- 7. Coupons & Discounts -->
                <a href="{{ route('admin.coupons.index') }}"
                   x-show="!sidebarFilter || 'coupons discounts offers promo'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.coupons.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.coupons.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    <span>Coupons & Discounts</span>
                </a>

                <!-- 8. Banners & Website Content -->
                <a href="{{ route('admin.banners.index') }}"
                   x-show="!sidebarFilter || 'banners hero slides website content text'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.banners.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.banners.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Banners & Content</span>
                </a>

                <!-- 9. Reports -->
                <a href="{{ route('admin.reports.index') }}"
                   x-show="!sidebarFilter || 'reports csv export analytics statements'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.reports.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Reports & CSV</span>
                </a>

                <!-- 10. Website Settings -->
                <a href="{{ route('admin.settings.index') }}"
                   x-show="!sidebarFilter || 'settings configuration logo address phone whatsapp general'.includes(sidebarFilter.toLowerCase())"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.settings.*') ? 'bg-emerald-50 text-emerald-700 font-bold border-l-4 border-emerald-600 shadow-2xs' : 'text-slate-600 hover:bg-slate-100/80 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 {{ request()->routeIs('admin.settings.*') ? 'text-emerald-600' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Website Settings (Logo, Address)</span>
                </a>

                <!-- Auxiliary Tools (Inventory & Staff) -->
                <div class="pt-3 pb-1 px-3 text-[10px] uppercase font-bold text-slate-400 tracking-wider">Additional Tools</div>

                <a href="{{ route('admin.inventory.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition text-slate-500 hover:bg-slate-100 hover:text-slate-800 {{ request()->routeIs('admin.inventory.*') ? 'bg-slate-100 text-slate-900 font-bold' : '' }}">
                    <span class="text-sm">📦</span>
                    <span>Stock & Inward Logs</span>
                </a>

                <a href="{{ route('admin.staff.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-xl transition text-slate-500 hover:bg-slate-100 hover:text-slate-800 {{ request()->routeIs('admin.staff.*') ? 'bg-slate-100 text-slate-900 font-bold' : '' }}">
                    <span class="text-sm">🛡️</span>
                    <span>Staff & Access</span>
                </a>

            </nav>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-3.5 border-t border-slate-100 bg-slate-50/50 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between text-xs font-bold text-emerald-700 hover:text-emerald-800 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200/80 transition">
                <span class="flex items-center gap-1.5">
                    <span>🌐</span> View Storefront
                </span>
                <span>↗</span>
            </a>

            <div class="flex items-center justify-between pt-1 px-1">
                <div class="flex items-center gap-2.5 text-xs">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center border border-emerald-300">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="truncate max-w-[110px]">
                        <div class="font-bold text-slate-800 text-xs truncate">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] text-slate-400">Super Admin</div>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-slate-400 hover:text-rose-600 text-xs p-1.5 rounded-lg hover:bg-rose-50 transition" title="Sign Out">
                        🚪
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 lg:pl-64 flex flex-col min-h-screen">
        
        <!-- Admin Top Navigation Bar (Slyzyy & Starpath Style) -->
        <header class="h-16 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30 shadow-2xs">
            <div class="flex items-center gap-4 flex-1">
                <button type="button" @click="sidebarOpen = true" class="lg:hidden text-slate-600 hover:text-slate-900 p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <!-- Top Search Bar (Image 1 & 2 style) -->
                <div class="relative max-w-md w-full hidden sm:block">
                    <form action="{{ route('admin.orders.index') }}" method="GET">
                        <div class="relative flex items-center">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text"
                                   name="search"
                                   placeholder="Search orders, products, customers..."
                                   class="w-full bg-slate-100 hover:bg-slate-100/80 focus:bg-white text-slate-900 placeholder:text-slate-400 pl-9 pr-4 py-1.5 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-xs transition outline-hidden">
                        </div>
                    </form>
                </div>
            </div>

            <!-- Top Actions & Date -->
            <div class="flex items-center gap-3 sm:gap-4 text-xs">
                <div class="hidden md:flex items-center gap-2 text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl font-medium">
                    <span>🗓️</span>
                    <span>{{ now()->format('F d, Y • h:i A') }}</span>
                </div>

                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="relative p-2 rounded-xl text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition" title="Pending Orders Alert">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    @php $badgeCount = \App\Models\Order::where('order_status', 'pending')->count(); @endphp
                    @if($badgeCount > 0)
                        <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-rose-500 rounded-full ring-2 ring-white animate-pulse"></span>
                    @endif
                </a>

                <div class="h-6 w-[1px] bg-slate-200"></div>

                <div class="flex items-center gap-2">
                    <img src="/images/nkd-logo.jpg" alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-emerald-500">
                    <span class="hidden sm:block font-bold text-slate-800 text-xs">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Flash Message Notification -->
        @if(session('success') || session('error') || session('status'))
            <div class="px-6 pt-4">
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
            </div>
        @endif

        <!-- Main Body -->
        <main class="flex-1 p-4 sm:p-6 space-y-6">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="h-12 border-t border-slate-200/80 px-6 flex items-center justify-between text-xs text-slate-500 bg-white">
            <span>{{ $admName }} Admin Management Suite</span>
            <span>{{ $admAddress }}</span>
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
