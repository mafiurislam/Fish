@extends('layouts.admin')

@section('title', 'Sales & Financial Reports')
@section('admin_title', 'Reports')

@section('content')
<div class="space-y-6" x-data="{ reportTab: 'daily' }">

    <!-- Export Controls & Date Filters Header -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-500">From:</span>
                <input type="date" name="start_date" value="{{ $startDate }}" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-slate-500">To:</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-xs">
                Filter Reports
            </button>
        </form>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.export.orders') }}" class="bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3.5 py-2 rounded-xl border border-slate-200 shadow-2xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Orders CSV
            </a>
            <a href="{{ route('admin.reports.export.products') }}" class="bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3.5 py-2 rounded-xl border border-slate-200 shadow-2xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export Products CSV
            </a>
        </div>
    </div>

    <!-- Metric KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="text-xs font-semibold text-slate-500">Total Net Revenue</div>
            <div class="text-2xl font-black text-slate-900 font-heading mt-1">₹{{ number_format($totalRevenue, 2) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Excludes cancelled orders</div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="text-xs font-semibold text-slate-500">Orders Processed</div>
            <div class="text-2xl font-black text-slate-900 font-heading mt-1">{{ $totalOrdersCount }}</div>
            <div class="text-[11px] text-slate-400 mt-1">In selected timeframe</div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="text-xs font-semibold text-slate-500">Average Order Value (AOV)</div>
            <div class="text-2xl font-black text-slate-900 font-heading mt-1">₹{{ number_format($averageOrderValue, 2) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Per transaction</div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="text-xs font-semibold text-slate-500">Total Discounts Given</div>
            <div class="text-2xl font-black text-emerald-700 font-heading mt-1">₹{{ number_format($totalDiscountGiven, 2) }}</div>
            <div class="text-[11px] text-slate-400 mt-1">Promotional coupon incentives</div>
        </div>
    </div>

    <!-- Report Type Tabs (5 Reports matching user requirements) -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs border-b border-slate-200/80">
        <button type="button"
                @click="reportTab = 'daily'"
                :class="reportTab === 'daily' ? 'border-emerald-600 text-emerald-700 bg-white font-bold shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900'"
                class="px-4 py-2.5 rounded-t-xl transition whitespace-nowrap border-b-2">
            1. Daily Sales Report
        </button>

        <button type="button"
                @click="reportTab = 'monthly'"
                :class="reportTab === 'monthly' ? 'border-emerald-600 text-emerald-700 bg-white font-bold shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900'"
                class="px-4 py-2.5 rounded-t-xl transition whitespace-nowrap border-b-2">
            2. Monthly Sales Report
        </button>

        <button type="button"
                @click="reportTab = 'orders'"
                :class="reportTab === 'orders' ? 'border-emerald-600 text-emerald-700 bg-white font-bold shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900'"
                class="px-4 py-2.5 rounded-t-xl transition whitespace-nowrap border-b-2">
            3. Total Orders Report
        </button>

        <button type="button"
                @click="reportTab = 'products'"
                :class="reportTab === 'products' ? 'border-emerald-600 text-emerald-700 bg-white font-bold shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900'"
                class="px-4 py-2.5 rounded-t-xl transition whitespace-nowrap border-b-2">
            4. Product Sales Report
        </button>

        <button type="button"
                @click="reportTab = 'customers'"
                :class="reportTab === 'customers' ? 'border-emerald-600 text-emerald-700 bg-white font-bold shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900'"
                class="px-4 py-2.5 rounded-t-xl transition whitespace-nowrap border-b-2">
            5. Customer Report
        </button>
    </div>

    <!-- 1. Daily Sales Table -->
    <div x-show="reportTab === 'daily'" class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h4 class="font-extrabold text-sm text-slate-900 font-heading">Daily Sales Breakdown</h4>
            <span class="text-xs text-slate-400">Total days recorded: {{ $dailySales->count() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-4">Date</th>
                        <th class="py-3.5 px-4">Orders Placed</th>
                        <th class="py-3.5 px-4">Total Revenue (INR)</th>
                        <th class="py-3.5 px-4">Average Order Value</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($dailySales as $day)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ \Carbon\Carbon::parse($day->sale_date)->format('d M Y (D)') }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $day->orders_count }} orders</td>
                            <td class="py-3.5 px-4 font-extrabold text-emerald-700 font-mono">₹{{ number_format($day->total_sales, 2) }}</td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">₹{{ number_format($day->avg_order, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">No daily sales in selected date range.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Monthly Sales Table -->
    <div x-show="reportTab === 'monthly'" x-cloak class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h4 class="font-extrabold text-sm text-slate-900 font-heading">Monthly Sales Performance</h4>
            <span class="text-xs text-slate-400">Past 12 months</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-4">Month</th>
                        <th class="py-3.5 px-4">Total Orders</th>
                        <th class="py-3.5 px-4">Gross Revenue (INR)</th>
                        <th class="py-3.5 px-4">Monthly Share</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @php $sumSales = $monthlySales->sum('total_sales'); @endphp
                    @forelse($monthlySales as $mon)
                        @php $share = $sumSales > 0 ? round(($mon->total_sales / $sumSales) * 100, 1) : 0; @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ \Carbon\Carbon::parse($mon->month_key . '-01')->format('F Y') }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $mon->orders_count }} orders</td>
                            <td class="py-3.5 px-4 font-extrabold text-slate-900 font-mono">₹{{ number_format($mon->total_sales, 2) }}</td>
                            <td class="py-3.5 px-4">
                                <span class="bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 rounded text-[11px] font-bold">{{ $share }}%</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">No monthly sales data found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. Total Orders Report Table -->
    <div x-show="reportTab === 'orders'" x-cloak class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h4 class="font-extrabold text-sm text-slate-900 font-heading">Total Orders by Status</h4>
            <span class="text-xs text-slate-400">Fulfillment lifecycle breakdown</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-4">Status Name</th>
                        <th class="py-3.5 px-4">Order Count</th>
                        <th class="py-3.5 px-4">Cumulative Value (INR)</th>
                        <th class="py-3.5 px-4">Status Pill</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($ordersByStatus as $obs)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-900 capitalize">{{ str_replace('_', ' ', $obs->order_status) }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $obs->count }} orders</td>
                            <td class="py-3.5 px-4 font-extrabold text-slate-900 font-mono">₹{{ number_format($obs->total_val, 2) }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border bg-slate-50 text-slate-700 border-slate-200">
                                    {{ $obs->order_status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">No order status breakdown available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Product Sales Report Table -->
    <div x-show="reportTab === 'products'" x-cloak class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h4 class="font-extrabold text-sm text-slate-900 font-heading">Top Product Sales Performance</h4>
            <span class="text-xs text-slate-400">Ranked by gross sales volume</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-4">#</th>
                        <th class="py-3.5 px-4">Product Name</th>
                        <th class="py-3.5 px-4">Total Units Sold</th>
                        <th class="py-3.5 px-4">Total Revenue (INR)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($productSales as $index => $ps)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-mono text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $ps->product_name }}</td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $ps->total_qty }} units</td>
                            <td class="py-3.5 px-4 font-extrabold text-emerald-700 font-mono">₹{{ number_format($ps->total_revenue, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">No product sales recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 5. Customer Report Table -->
    <div x-show="reportTab === 'customers'" x-cloak class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h4 class="font-extrabold text-sm text-slate-900 font-heading">Customer Value & Purchase Report</h4>
            <span class="text-xs text-slate-400">Top shoppers ranked by lifetime spend</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80">
                    <tr>
                        <th class="py-3.5 px-4">Customer Name</th>
                        <th class="py-3.5 px-4">Email & Phone</th>
                        <th class="py-3.5 px-4">Total Orders</th>
                        <th class="py-3.5 px-4">Lifetime Spend (INR)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customerReport as $cr)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 font-bold text-slate-900">{{ $cr->name }}</td>
                            <td class="py-3.5 px-4 text-slate-500">
                                <div>{{ $cr->email }}</div>
                                <div class="text-[10px] font-mono">{{ $cr->phone ?? 'No phone' }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-slate-700">{{ $cr->orders_count }} orders</td>
                            <td class="py-3.5 px-4 font-extrabold text-slate-900 font-mono">₹{{ number_format($cr->total_spend ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-slate-400">No customer data recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
