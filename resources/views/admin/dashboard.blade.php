@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('admin_title', 'Dashboard')

@section('content')
<div class="space-y-5" x-data="{ chartMode: 'monthly' }">

    <!-- Mobile-First Quick Action Section Cards -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 font-heading">Quick Sections</h3>
                <p class="text-[11px] text-slate-500">Tap any section to manage quickly</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-3.5 py-2 rounded-xl shadow-xs transition flex items-center gap-1.5">
                <span>+ Upload Product</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5 text-xs font-bold">
            <a href="{{ route('admin.products.create') }}" class="p-3 rounded-xl bg-emerald-50 hover:bg-emerald-100/80 border border-emerald-200 text-emerald-900 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-emerald-600 text-white flex items-center justify-center text-base shadow-xs">➕</span>
                <span>New Product</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">🐟</span>
                <span>All Products ({{ $totalProducts }})</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition relative">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">🛒</span>
                <span>Orders ({{ $totalOrders }})</span>
                @if($pendingOrders > 0)
                    <span class="absolute top-2 right-2 bg-amber-400 text-slate-950 text-[10px] font-black px-1.5 py-0.2 rounded-full">{{ $pendingOrders }}</span>
                @endif
            </a>
            <a href="{{ route('admin.categories.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">🗂️</span>
                <span>Categories</span>
            </a>
            <a href="{{ route('admin.banners.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">🖼️</span>
                <span>Banner Slider</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">⚙️</span>
                <span>Store Settings</span>
            </a>
            <a href="{{ route('admin.credentials.index') }}" class="p-3 rounded-xl bg-amber-50 hover:bg-amber-100/80 border border-amber-200 text-amber-950 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-amber-200 flex items-center justify-center text-base">🔐</span>
                <span>Login &amp; Password</span>
            </a>
        </div>
    </div>

    <!-- Top KPI Row (2 columns on mobile, 4 on desktop) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
        
        <!-- Total Sales -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-[11px] sm:text-xs font-semibold">
                <span>Total Sales</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">₹</span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-2 font-heading tracking-tight truncate">
                ₹{{ number_format($totalSales, 0) }}
            </div>
            <div class="text-[10px] sm:text-xs text-emerald-600 font-bold mt-1.5">
                Today's Sales: ₹{{ number_format($todayRevenue, 0) }}
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-[11px] sm:text-xs font-semibold">
                <span>Total Orders</span>
                <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold">📦</span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-2 font-heading tracking-tight">
                {{ number_format($totalOrders) }}
            </div>
            <div class="flex items-center gap-1.5 mt-1.5 text-[10px] sm:text-xs">
                <span class="font-bold text-amber-600">{{ $pendingOrders }} Pending</span>
                <span>•</span>
                <span class="font-bold text-emerald-600">{{ $deliveredOrders }} Delivered</span>
            </div>
        </div>

        <!-- Active Products -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-[11px] sm:text-xs font-semibold">
                <span>Products</span>
                <span class="w-7 h-7 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center font-bold">🐟</span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-2 font-heading tracking-tight">
                {{ number_format($totalProducts) }}
            </div>
            <div class="text-[10px] sm:text-xs text-rose-600 font-bold mt-1.5">
                Low Stock: {{ $lowStockProducts->count() + $outOfStockProducts->count() }}
            </div>
        </div>

        <!-- Total Customers -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-[11px] sm:text-xs font-semibold">
                <span>Customers</span>
                <span class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center font-bold">👥</span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-2 font-heading tracking-tight">
                {{ number_format($totalCustomers) }}
            </div>
            <div class="text-[10px] sm:text-xs text-slate-500 font-medium mt-1.5">
                Avg Order: ₹{{ number_format($avgPurchaseAmount, 0) }}
            </div>
        </div>

    </div>

    <!-- Recent Orders Section (Mobile Card View + Desktop Table) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
            <div>
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">Recent Orders</h3>
                <p class="text-[11px] text-slate-400">Latest orders and delivery status</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-xs whitespace-nowrap">
                View All Orders &rarr;
            </a>
        </div>

        <!-- Mobile Card List (Shown on small screens) -->
        <div class="divide-y divide-slate-100 md:hidden">
            @forelse($recentOrders as $order)
                @php
                    $firstItem = $order->items->first();
                    $productImage = $firstItem?->product?->primary_image_url ?? '/images/nkd-logo.jpg';
                    $itemCount = $order->items->count();
                    $statusPill = match($order->order_status) {
                        'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'confirmed', 'ready_for_dispatch', 'packed' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                        'processing', 'out_for_delivery' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-amber-50 text-amber-700 border-amber-200',
                    };
                @endphp
                <div class="p-3.5 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="font-mono font-bold text-xs text-slate-900">#{{ $order->order_number }}</span>
                        <span class="px-2.5 py-0.5 text-[10px] font-bold rounded-full border {{ $statusPill }}">
                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                        </span>
                    </div>
                    <div class="flex items-center gap-3">
                        <img src="{{ $productImage }}" onerror="this.src='/images/nkd-logo.jpg'" class="w-11 h-11 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-xs text-slate-900 truncate">{{ $firstItem?->product_name ?? 'Custom Order' }}</div>
                            <div class="text-[11px] text-slate-500 truncate">{{ $order->customer_name }} • {{ $order->customer_phone }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-extrabold text-sm text-emerald-700 font-heading">₹{{ number_format($order->total_amount, 0) }}</div>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-[11px] font-bold text-emerald-600 underline">Details &rarr;</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">No orders found.</div>
            @endforelse
        </div>

        <!-- Desktop Table (Hidden on small mobile screens) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Order ID</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Product</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4">Amount</th>
                        <th class="py-3.5 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentOrders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $productImage = $firstItem?->product?->primary_image_url ?? '/images/nkd-logo.jpg';
                            $itemCount = $order->items->count();
                            $statusPill = match($order->order_status) {
                                'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                'confirmed', 'ready_for_dispatch', 'packed' => 'bg-cyan-50 text-cyan-700 border-cyan-200/80',
                                'processing', 'out_for_delivery' => 'bg-blue-50 text-blue-700 border-blue-200/80',
                                'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                default => 'bg-amber-50 text-amber-700 border-amber-200/80',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900">#{{ $order->order_number }}</td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-900">{{ $order->customer_name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $order->customer_phone }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $productImage }}" onerror="this.src='/images/nkd-logo.jpg'" class="w-8 h-8 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <div class="font-medium text-slate-800 truncate max-w-[200px]">{{ $firstItem?->product_name ?? 'Order' }}</div>
                                        @if($itemCount > 1)
                                            <div class="text-[10px] text-slate-400">+{{ $itemCount - 1 }} more</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-block px-2.5 py-1 text-[11px] font-bold rounded-lg border {{ $statusPill }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-extrabold text-slate-900 whitespace-nowrap font-heading">
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline">
                                    <span>Details</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">No customer orders recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sales Analytics & Best Selling Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        
        <!-- Sales Analytics Chart (Col 8) -->
        <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">Sales Analytics</h3>
                        <p class="text-[11px] text-slate-400">Monthly and weekly sales overview</p>
                    </div>

                    <div class="bg-slate-100 p-0.5 rounded-lg flex text-xs font-semibold text-slate-600">
                        <button type="button"
                                @click="chartMode = 'monthly'"
                                :class="chartMode === 'monthly' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                                class="px-2.5 py-1 rounded-md transition">
                            Monthly
                        </button>
                        <button type="button"
                                @click="chartMode = 'weekly'"
                                :class="chartMode === 'weekly' ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-500 hover:text-slate-800'"
                                class="px-2.5 py-1 rounded-md transition">
                            7 Days
                        </button>
                    </div>
                </div>

                <!-- Monthly Bar Chart View -->
                <div x-show="chartMode === 'monthly'" class="pt-4 overflow-x-auto">
                    @php $maxMonthly = max(array_merge([1000], $monthlySales)); @endphp
                    <div class="relative flex items-end justify-between gap-1.5 sm:gap-3 h-44 sm:h-52 pt-6 pb-2 border-b border-slate-100 min-w-[320px]">
                        @foreach($monthlyLabels as $mIndex => $monthName)
                            @php 
                                $val = $monthlySales[$mIndex] ?? 0;
                                $calcHeight = $maxMonthly > 0 ? max(12, round(($val / $maxMonthly) * 100)) : 12;
                            @endphp
                            <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end relative z-10 group">
                                <div class="w-full max-w-[22px] sm:max-w-[28px] bg-gradient-to-t from-emerald-600 to-teal-400 rounded-t-lg transition-all duration-300 relative cursor-pointer shadow-xs"
                                     style="height: {{ $calcHeight }}%">
                                    <div class="hidden group-hover:block absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow-lg whitespace-nowrap z-20">
                                        ₹{{ number_format($val, 0) }}
                                    </div>
                                </div>
                                <div class="text-[10px] font-medium text-slate-400">{{ $monthName }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 7-Day Bar Chart View -->
                <div x-show="chartMode === 'weekly'" x-cloak class="pt-4">
                    @php $maxSale = max(array_merge([500], $chartSales)); @endphp
                    <div class="relative flex items-end justify-between gap-2 sm:gap-3 h-44 sm:h-52 pt-6 pb-2 border-b border-slate-100">
                        @foreach($chartSales as $idx => $val)
                            @php $height = max(10, round(($val / $maxSale) * 100)); @endphp
                            <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end relative z-10 group">
                                <div class="w-full max-w-[32px] bg-gradient-to-t from-sky-500 to-blue-500 rounded-t-lg transition-all duration-300 relative cursor-pointer shadow-xs"
                                     style="height: {{ $height }}%">
                                    <div class="hidden group-hover:block absolute -top-8 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[10px] font-bold px-2 py-0.5 rounded shadow-lg whitespace-nowrap z-20">
                                        ₹{{ number_format($val, 0) }}
                                    </div>
                                </div>
                                <div class="text-[10px] font-medium text-slate-400 truncate max-w-[50px] text-center">{{ $chartDates[$idx] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Best-Selling Products (Col 4) -->
        <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="font-extrabold text-sm text-slate-900 font-heading">Top Selling Products</h3>
                    <a href="{{ route('admin.products.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-bold hover:underline">View All</a>
                </div>
                <div class="divide-y divide-slate-100 mt-2">
                    @forelse($topProducts as $top)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-bold text-xs text-slate-800 truncate">{{ $top->product_name }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $top->total_qty }} sold</div>
                            </div>
                            <div class="font-extrabold text-xs text-slate-900 text-right whitespace-nowrap">
                                ₹{{ number_format($top->total_revenue, 0) }}
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 text-center py-6">No product sales recorded yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- Admin Login Credentials (ID, Username & Password) Section -->
    <div id="admin-credentials-section"
         class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-6 shadow-xs"
         x-data="{ showDashPass: false, showDashConfirm: false }">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
            <div class="flex items-start gap-3">
                <span class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 flex items-center justify-center text-lg flex-shrink-0">🔐</span>
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">Admin Login Credentials (ID, Username &amp; Password)</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">
                        Current active login ID: <span class="font-mono font-bold text-slate-900">{{ auth()->user()->username ?: auth()->user()->email }}</span>. Saving new details permanently replaces the old login.
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.credentials.index') }}" class="self-start sm:self-center text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-3 py-1.5 rounded-xl transition whitespace-nowrap">
                Full Security Page &rarr;
            </a>
        </div>

        <form action="{{ route('admin.credentials.update') }}" method="POST" class="mt-4 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 text-xs">
                <div>
                    <label for="dash_username" class="block font-bold text-slate-700 mb-1.5">New Admin Username / ID *</label>
                    <input type="text"
                           id="dash_username"
                           name="username"
                           value="{{ old('username', auth()->user()->username ?? '') }}"
                           required
                           autocomplete="off"
                           placeholder="Enter new username / ID"
                           class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-hidden transition">
                </div>

                <div>
                    <label for="dash_new_password" class="block font-bold text-slate-700 mb-1.5">New Password</label>
                    <div class="relative">
                        <input :type="showDashPass ? 'text' : 'password'"
                               id="dash_new_password"
                               name="new_password"
                               autocomplete="new-password"
                               placeholder="Enter new password"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-3.5 pr-10 py-2.5 text-xs text-slate-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-hidden transition">
                        <button type="button"
                                @click="showDashPass = !showDashPass"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 cursor-pointer">
                            <span x-text="showDashPass ? '🙈' : '👁️'" class="text-xs"></span>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="dash_new_password_confirmation" class="block font-bold text-slate-700 mb-1.5">Confirm New Password</label>
                    <div class="relative">
                        <input :type="showDashConfirm ? 'text' : 'password'"
                               id="dash_new_password_confirmation"
                               name="new_password_confirmation"
                               autocomplete="new-password"
                               placeholder="Re-enter new password"
                               class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-3.5 pr-10 py-2.5 text-xs text-slate-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-hidden transition">
                        <button type="button"
                                @click="showDashConfirm = !showDashConfirm"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 cursor-pointer">
                            <span x-text="showDashConfirm ? '🙈' : '👁️'" class="text-xs"></span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                <p class="text-[11px] text-slate-500">
                    Old Username/ID &amp; Password will be removed as soon as you save. Leave password blank only if changing Username/ID alone.
                </p>
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-xs transition cursor-pointer whitespace-nowrap">
                    Save New Username &amp; Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
