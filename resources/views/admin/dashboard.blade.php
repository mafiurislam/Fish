@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('admin_title', 'ড্যাশবোর্ড (Dashboard)')

@section('content')
<div class="space-y-5" x-data="{ chartMode: 'monthly' }">

    <!-- Mobile-First Quick Action Section Cards -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="font-extrabold text-sm text-slate-900 font-heading">কুইক ম্যানেজমেন্ট সেকশন (Quick Sections)</h3>
                <p class="text-[11px] text-slate-500">যেকোনো সেকশনে ট্যাপ করে সহজেই কাজ করুন</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-3.5 py-2 rounded-xl shadow-xs transition flex items-center gap-1.5">
                <span>+ প্রোডাক্ট আপলোড</span>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5 text-xs font-bold">
            <a href="{{ route('admin.products.create') }}" class="p-3 rounded-xl bg-emerald-50 hover:bg-emerald-100/80 border border-emerald-200 text-emerald-900 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-emerald-600 text-white flex items-center justify-center text-base shadow-xs">➕</span>
                <span>নতুন প্রোডাক্ট</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">🐟</span>
                <span>সব প্রোডাক্ট ({{ $totalProducts }})</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition relative">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">🛒</span>
                <span>অর্ডারস ({{ $totalOrders }})</span>
                @if($pendingOrders > 0)
                    <span class="absolute top-2 right-2 bg-amber-400 text-slate-950 text-[10px] font-black px-1.5 py-0.2 rounded-full">{{ $pendingOrders }}</span>
                @endif
            </a>
            <a href="{{ route('admin.categories.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">🗂️</span>
                <span>ক্যাটাগরি</span>
            </a>
            <a href="{{ route('admin.banners.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">🖼️</span>
                <span>ব্যানার স্লাইডার</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="p-3 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200/80 text-slate-800 flex flex-col items-center text-center gap-1.5 transition">
                <span class="w-9 h-9 rounded-full bg-white border border-slate-200 flex items-center justify-center text-base">⚙️</span>
                <span>স্টোর সেটিংস</span>
            </a>
        </div>
    </div>

    <!-- Top KPI Row (2 columns on mobile, 4 on desktop) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
        
        <!-- Total Sales -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-[11px] sm:text-xs font-semibold">
                <span>মোট বিক্রি (Sales)</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">₹</span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-2 font-heading tracking-tight truncate">
                ₹{{ number_format($totalSales, 0) }}
            </div>
            <div class="text-[10px] sm:text-xs text-emerald-600 font-bold mt-1.5">
                আজকের বিক্রি: ₹{{ number_format($todayRevenue, 0) }}
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-[11px] sm:text-xs font-semibold">
                <span>মোট অর্ডার (Orders)</span>
                <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold">📦</span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-2 font-heading tracking-tight">
                {{ number_format($totalOrders) }}
            </div>
            <div class="flex items-center gap-1.5 mt-1.5 text-[10px] sm:text-xs">
                <span class="font-bold text-amber-600">{{ $pendingOrders }} পেন্ডিং</span>
                <span>•</span>
                <span class="font-bold text-emerald-600">{{ $deliveredOrders }} সম্পন্ন</span>
            </div>
        </div>

        <!-- Active Products -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-[11px] sm:text-xs font-semibold">
                <span>প্রোডাক্টস (Catalog)</span>
                <span class="w-7 h-7 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center font-bold">🐟</span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-2 font-heading tracking-tight">
                {{ number_format($totalProducts) }}
            </div>
            <div class="text-[10px] sm:text-xs text-rose-600 font-bold mt-1.5">
                লো-স্টক: {{ $lowStockProducts->count() + $outOfStockProducts->count() }} টি
            </div>
        </div>

        <!-- Total Customers -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 sm:p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-[11px] sm:text-xs font-semibold">
                <span>কাস্টমার (Users)</span>
                <span class="w-7 h-7 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center font-bold">👥</span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-900 mt-2 font-heading tracking-tight">
                {{ number_format($totalCustomers) }}
            </div>
            <div class="text-[10px] sm:text-xs text-slate-500 font-medium mt-1.5">
                গড় অর্ডার: ₹{{ number_format($avgPurchaseAmount, 0) }}
            </div>
        </div>

    </div>

    <!-- Recent Orders Section (Mobile Card View + Desktop Table) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-2">
            <div>
                <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">সাম্প্রতিক অর্ডারসমূহ (Recent Orders)</h3>
                <p class="text-[11px] text-slate-400">নতুন অর্ডার এবং ডেলিভারি স্ট্যাটাস</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-xs whitespace-nowrap">
                সব অর্ডার দেখুন &rarr;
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
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="text-[11px] font-bold text-emerald-600 underline">বিস্তারিত &rarr;</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">কোনো অর্ডার পাওয়া যায়নি।</div>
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
                                    <span>বিস্তারিত</span>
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
                        <h3 class="font-extrabold text-sm sm:text-base text-slate-900 font-heading">সেলস অ্যানালিটিক্স (Sales Chart)</h3>
                        <p class="text-[11px] text-slate-400">মাসিক এবং সাপ্তাহিক বিক্রির হিসাব</p>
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
                    <h3 class="font-extrabold text-sm text-slate-900 font-heading">জনপ্রিয় প্রোডাক্ট (Top Selling)</h3>
                    <a href="{{ route('admin.products.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-bold hover:underline">সব দেখুন</a>
                </div>
                <div class="divide-y divide-slate-100 mt-2">
                    @forelse($topProducts as $top)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-bold text-xs text-slate-800 truncate">{{ $top->product_name }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $top->total_qty }} টি বিক্রি হয়েছে</div>
                            </div>
                            <div class="font-extrabold text-xs text-slate-900 text-right whitespace-nowrap">
                                ₹{{ number_format($top->total_revenue, 0) }}
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 text-center py-6">এখনও কোনো প্রোডাক্ট বিক্রির তথ্য নেই।</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
