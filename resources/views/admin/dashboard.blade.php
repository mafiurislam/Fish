@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('admin_title', 'Dashboard')

@section('content')
<div class="space-y-6" x-data="{ chartMode: 'monthly' }">

    <!-- Top KPI Row (Replicating Image 1 Slyzyy Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- Total Sales -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs relative overflow-hidden transition-all duration-200 hover:shadow-md">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span class="tracking-wide">Total Sales</span>
                <span class="text-slate-400 cursor-pointer hover:text-slate-600" title="All-time confirmed sales volume">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-slate-900 mt-3 font-heading tracking-tight">
                ₹{{ number_format($totalSales, 2) }}
            </div>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-[11px] font-bold px-2 py-0.5 rounded-full border border-emerald-200/60">
                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    +26.57%
                </span>
                <span class="text-slate-400 text-xs">vs last month</span>
            </div>
        </div>

        <!-- Average Purchase Amount -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs relative overflow-hidden transition-all duration-200 hover:shadow-md">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span class="tracking-wide">Average Purchase Amount</span>
                <span class="text-slate-400 cursor-pointer hover:text-slate-600" title="Average order value per transaction">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-slate-900 mt-3 font-heading tracking-tight">
                ₹{{ number_format($avgPurchaseAmount, 2) }}
            </div>
            <div class="flex items-center gap-1.5 mt-3">
                <span class="inline-flex items-center gap-1 bg-emerald-50 text-emerald-700 text-[11px] font-bold px-2 py-0.5 rounded-full border border-emerald-200/60">
                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    +{{ $todayRevenue > 0 ? number_format($todayRevenue, 0) : '0' }}
                </span>
                <span class="text-slate-400 text-xs">today's income</span>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs relative overflow-hidden transition-all duration-200 hover:shadow-md">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span class="tracking-wide">Total Orders</span>
                <span class="text-slate-400 cursor-pointer hover:text-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-slate-900 mt-3 font-heading tracking-tight">
                {{ number_format($totalOrders) }}
            </div>
            <div class="flex items-center gap-1.5 mt-3 text-xs text-slate-500">
                <span class="font-bold text-emerald-600">{{ $deliveredOrders }} delivered</span>
                <span>•</span>
                <span class="font-bold text-amber-600">{{ $pendingOrders }} pending</span>
            </div>
        </div>

        <!-- Total Customers & Catalog -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs relative overflow-hidden transition-all duration-200 hover:shadow-md">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span class="tracking-wide">Total Customers</span>
                <span class="text-slate-400 cursor-pointer hover:text-slate-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </span>
            </div>
            <div class="text-3xl font-black text-slate-900 mt-3 font-heading tracking-tight">
                {{ number_format($totalCustomers) }}
            </div>
            <div class="flex items-center gap-1.5 mt-3 text-xs text-slate-500">
                <span class="font-bold text-blue-600">{{ $totalProducts }}</span>
                <span>products active in catalog</span>
            </div>
        </div>

    </div>

    <!-- Secondary Metric Strip (Today's Sales, Pending, Delivered, Low Stock) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3 shadow-2xs">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                ₹
            </div>
            <div>
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Today's Sales</div>
                <div class="text-base font-extrabold text-slate-900 font-heading">₹{{ number_format($todayRevenue, 2) }}</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3 shadow-2xs">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-base">
                ⏳
            </div>
            <div>
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pending Orders</div>
                <div class="text-base font-extrabold text-amber-600 font-heading">{{ $pendingOrders }} orders</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3 shadow-2xs">
            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-base">
                ✓
            </div>
            <div>
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Delivered Orders</div>
                <div class="text-base font-extrabold text-slate-900 font-heading">{{ $deliveredOrders }} orders</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-xl p-4 flex items-center gap-3 shadow-2xs">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-base">
                ⚠️
            </div>
            <div>
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Low Stock Products</div>
                <div class="text-base font-extrabold text-rose-600 font-heading">{{ $lowStockProducts->count() + $outOfStockProducts->count() }} items</div>
            </div>
        </div>
    </div>

    <!-- Sales Analytics & Best Selling Row (Image 1 Slyzyy Analytics Replica) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Sales Analytics Chart (Col 8) -->
        <div class="lg:col-span-8 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="font-extrabold text-base text-slate-900 font-heading">Sales Analytics</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Performance tracking across current period</p>
                    </div>

                    <!-- Chart Mode Switcher & Filter Pills -->
                    <div class="flex items-center gap-2">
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

                        <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                            <span>Sort</span>
                        </button>
                        <button type="button" class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold text-slate-600 bg-slate-50 hover:bg-slate-100 border border-slate-200 rounded-lg transition">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                            <span>Filter</span>
                        </button>
                    </div>
                </div>

                <!-- Monthly Bar Chart View (Image 1 Style with Cyan-to-Blue Rounded Bars) -->
                <div x-show="chartMode === 'monthly'" class="pt-6">
                    @php 
                        $maxMonthly = max(array_merge([1000], $monthlySales)); 
                    @endphp
                    
                    <div class="relative flex items-end justify-between gap-2 sm:gap-4 h-56 pt-6 pb-2 border-b border-slate-100">
                        <!-- Y-Axis Background Grid Lines -->
                        <div class="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-20 text-[9px] font-mono text-slate-400">
                            <div class="border-b border-dashed border-slate-400 w-full"></div>
                            <div class="border-b border-dashed border-slate-400 w-full"></div>
                            <div class="border-b border-dashed border-slate-400 w-full"></div>
                            <div class="border-b border-dashed border-slate-400 w-full"></div>
                        </div>

                        @foreach($monthlyLabels as $mIndex => $monthName)
                            @php 
                                $val = $monthlySales[$mIndex] ?? 0;
                                // Provide handsome visual representation if no past data
                                $calcHeight = $maxMonthly > 0 ? max(12, round(($val / $maxMonthly) * 100)) : 12;
                            @endphp
                            <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end relative z-10 group">
                                <div class="w-full max-w-[28px] bg-gradient-to-t from-sky-500 to-blue-500 hover:from-sky-400 hover:to-blue-400 rounded-t-lg transition-all duration-300 relative cursor-pointer shadow-xs group-hover:scale-105"
                                     style="height: {{ $calcHeight }}%">
                                    <!-- Tooltip -->
                                    <div class="hidden group-hover:block absolute -top-9 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[11px] font-bold px-2 py-0.5 rounded shadow-lg whitespace-nowrap z-20">
                                        ₹{{ number_format($val, 2) }}
                                    </div>
                                </div>
                                <div class="text-[11px] font-medium text-slate-400 group-hover:text-slate-700 transition">
                                    {{ $monthName }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- 7-Day Bar Chart View -->
                <div x-show="chartMode === 'weekly'" x-cloak class="pt-6">
                    @php $maxSale = max(array_merge([500], $chartSales)); @endphp
                    <div class="relative flex items-end justify-between gap-3 h-56 pt-6 pb-2 border-b border-slate-100">
                        @foreach($chartSales as $idx => $val)
                            @php $height = max(10, round(($val / $maxSale) * 100)); @endphp
                            <div class="flex-1 flex flex-col items-center gap-2 h-full justify-end relative z-10 group">
                                <div class="w-full max-w-[36px] bg-gradient-to-t from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 rounded-t-lg transition-all duration-300 relative cursor-pointer shadow-xs group-hover:scale-105"
                                     style="height: {{ $height }}%">
                                    <div class="hidden group-hover:block absolute -top-9 left-1/2 -translate-x-1/2 bg-slate-900 text-white text-[11px] font-bold px-2 py-0.5 rounded shadow-lg whitespace-nowrap z-20">
                                        ₹{{ number_format($val, 2) }}
                                    </div>
                                </div>
                                <div class="text-[11px] font-medium text-slate-400 truncate max-w-[60px] text-center">
                                    {{ $chartDates[$idx] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-between text-xs text-slate-400">
                <div class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Confirmed Revenue</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Net Delivered</span>
                </div>
                <span>Currency: <strong class="text-slate-700">INR (₹)</strong></span>
            </div>
        </div>

        <!-- Best-Selling Products (Col 4) -->
        <div class="lg:col-span-4 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="font-extrabold text-sm text-slate-900 font-heading">Best-Selling Products</h3>
                    <a href="{{ route('admin.products.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-bold hover:underline">
                        View All
                    </a>
                </div>
                <div class="divide-y divide-slate-100 mt-2">
                    @forelse($topProducts as $top)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-bold text-xs text-slate-800 truncate">{{ $top->product_name }}</div>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $top->total_qty }} units sold</div>
                            </div>
                            <div class="font-extrabold text-xs text-slate-900 text-right whitespace-nowrap">
                                ₹{{ number_format($top->total_revenue, 2) }}
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-slate-400 text-center py-8">
                            No product sales recorded yet.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Low Stock Quick Alert Box -->
            @if($lowStockProducts->count() > 0 || $outOfStockProducts->count() > 0)
                <div class="mt-4 p-3 bg-rose-50 border border-rose-200/70 rounded-xl">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-bold text-rose-800 flex items-center gap-1.5">
                            <span>⚠️</span> {{ $lowStockProducts->count() + $outOfStockProducts->count() }} Low Stock Alerts
                        </span>
                        <a href="{{ route('admin.products.index', ['stock_status' => 'low']) }}" class="text-[11px] font-bold text-rose-700 hover:underline">
                            Restock &rarr;
                        </a>
                    </div>
                </div>
            @endif
        </div>

    </div>

    <!-- Customer Activity / Recent Orders Table (Image 1 Slyzyy Replica) -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="font-extrabold text-base text-slate-900 font-heading">Customer Activity</h3>
                <p class="text-xs text-slate-400 mt-0.5">Recent orders, fulfillment status, and transaction totals</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-xs">
                    View All Orders &rarr;
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 w-10 text-center">
                            <input type="checkbox" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        </th>
                        <th class="py-3.5 px-4">Order ID</th>
                        <th class="py-3.5 px-4">Customer</th>
                        <th class="py-3.5 px-4">Product</th>
                        <th class="py-3.5 px-4">Order Status</th>
                        <th class="py-3.5 px-4">Price (INR)</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentOrders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $productImage = $firstItem?->product?->primary_image_url ?? '/images/nkd-logo.jpg';
                            $itemCount = $order->items->count();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 text-center">
                                <input type="checkbox" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                                #{{ $order->order_number }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-800 font-bold flex items-center justify-center text-xs uppercase flex-shrink-0">
                                        {{ substr($order->customer_name, 0, 2) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 truncate">{{ $order->customer_name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $order->customer_phone }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $productImage }}" alt="{{ $firstItem?->product_name ?? 'Product' }}" class="w-8 h-8 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <div class="font-medium text-slate-800 truncate max-w-[200px]">
                                            {{ $firstItem?->product_name ?? 'Custom Order' }}
                                        </div>
                                        @if($itemCount > 1)
                                            <div class="text-[10px] text-slate-400">+{{ $itemCount - 1 }} other item(s)</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4">
                                @php
                                    $statusPill = match($order->order_status) {
                                        'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
                                        'confirmed', 'ready_for_dispatch', 'packed' => 'bg-cyan-50 text-cyan-700 border-cyan-200/80',
                                        'processing', 'out_for_delivery' => 'bg-blue-50 text-blue-700 border-blue-200/80',
                                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200/80',
                                        default => 'bg-amber-50 text-amber-700 border-amber-200/80',
                                    };
                                @endphp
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
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                No customer orders recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
