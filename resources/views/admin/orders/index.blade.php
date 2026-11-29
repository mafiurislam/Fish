@extends('layouts.admin')

@section('title', 'Order Management')
@section('admin_title', 'Orders')

@section('content')
<div class="space-y-6">

    <!-- Top 4 Summary Cards (Direct Replica of Starpath Image 2) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <!-- 1. Orders Completed -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs relative overflow-hidden transition-all hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-lg">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                </div>
                <button type="button" class="text-slate-300 hover:text-slate-500 text-sm font-bold">•••</button>
            </div>
            <div class="mt-4">
                <div class="text-xs font-semibold text-slate-500">Orders Completed</div>
                <div class="text-3xl font-black text-emerald-600 mt-1 font-heading">
                    {{ number_format($statusCounts['delivered']) }}
                </div>
            </div>
        </div>

        <!-- 2. Orders Confirmed -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs relative overflow-hidden transition-all hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center font-bold text-lg">
                    <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <button type="button" class="text-slate-300 hover:text-slate-500 text-sm font-bold">•••</button>
            </div>
            <div class="mt-4">
                <div class="text-xs font-semibold text-slate-500">Orders Confirmed</div>
                <div class="text-3xl font-black text-cyan-600 mt-1 font-heading">
                    {{ number_format($statusCounts['confirmed']) }}
                </div>
            </div>
        </div>

        <!-- 3. Orders Cancelled -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs relative overflow-hidden transition-all hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-lg">
                    <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                </div>
                <button type="button" class="text-slate-300 hover:text-slate-500 text-sm font-bold">•••</button>
            </div>
            <div class="mt-4">
                <div class="text-xs font-semibold text-slate-500">Orders Cancelled</div>
                <div class="text-3xl font-black text-rose-600 mt-1 font-heading">
                    {{ number_format($statusCounts['cancelled']) }}
                </div>
            </div>
        </div>

        <!-- 4. Orders Pending / Refund -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs relative overflow-hidden transition-all hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <button type="button" class="text-slate-300 hover:text-slate-500 text-sm font-bold">•••</button>
            </div>
            <div class="mt-4">
                <div class="text-xs font-semibold text-slate-500">Orders Pending</div>
                <div class="text-3xl font-black text-amber-600 mt-1 font-heading">
                    {{ number_format($statusCounts['pending']) }}
                </div>
            </div>
        </div>

    </div>

    <!-- Status Tabs (All, New/Pending, Confirmed, Processing, Shipped/Out for Delivery, Delivered, Cancelled) -->
    <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs border-b border-slate-200/80">
        <a href="{{ route('admin.orders.index') }}" 
           class="px-4 py-2.5 rounded-t-xl font-bold transition whitespace-nowrap border-b-2 {{ !request('status') ? 'border-emerald-600 text-emerald-700 bg-white shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
            All Orders ({{ $statusCounts['all'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" 
           class="px-4 py-2.5 rounded-t-xl font-bold transition whitespace-nowrap border-b-2 {{ request('status') === 'pending' ? 'border-amber-500 text-amber-700 bg-white shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
            Pending ({{ $statusCounts['pending'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'confirmed']) }}" 
           class="px-4 py-2.5 rounded-t-xl font-bold transition whitespace-nowrap border-b-2 {{ request('status') === 'confirmed' ? 'border-cyan-500 text-cyan-700 bg-white shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
            Confirmed ({{ $statusCounts['confirmed'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" 
           class="px-4 py-2.5 rounded-t-xl font-bold transition whitespace-nowrap border-b-2 {{ request('status') === 'processing' ? 'border-blue-500 text-blue-700 bg-white shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
            Processing ({{ $statusCounts['processing'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'packed']) }}" 
           class="px-4 py-2.5 rounded-t-xl font-bold transition whitespace-nowrap border-b-2 {{ request('status') === 'packed' ? 'border-purple-500 text-purple-700 bg-white shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
            Packed ({{ $statusCounts['packed'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'out_for_delivery']) }}" 
           class="px-4 py-2.5 rounded-t-xl font-bold transition whitespace-nowrap border-b-2 {{ request('status') === 'out_for_delivery' ? 'border-indigo-500 text-indigo-700 bg-white shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
            Shipped / Out ({{ $statusCounts['out_for_delivery'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" 
           class="px-4 py-2.5 rounded-t-xl font-bold transition whitespace-nowrap border-b-2 {{ request('status') === 'delivered' ? 'border-emerald-600 text-emerald-700 bg-white shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
            Delivered ({{ $statusCounts['delivered'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" 
           class="px-4 py-2.5 rounded-t-xl font-bold transition whitespace-nowrap border-b-2 {{ request('status') === 'cancelled' ? 'border-rose-500 text-rose-700 bg-white shadow-2xs' : 'border-transparent text-slate-500 hover:text-slate-900' }}">
            Cancelled ({{ $statusCounts['cancelled'] }})
        </a>
    </div>

    <!-- Search & Filter Controls -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <div class="sm:col-span-5 relative">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search Order #, Customer, Phone, SKU, PIN..."
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <div class="sm:col-span-3">
                <select name="payment_status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                    <option value="">All Payment Statuses</option>
                    <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending Payment</option>
                    <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ request('payment_status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            <div class="sm:col-span-2">
                <input type="date"
                       name="date"
                       value="{{ request('date') }}"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-700 focus:outline-hidden">
            </div>

            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2.5 rounded-xl transition shadow-xs">
                    Filter
                </button>
                <a href="{{ route('admin.orders.index') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl border border-slate-200 transition" title="Reset Filters">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Starpath Table Replica -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">#ORDERS</th>
                        <th class="py-3.5 px-4">PRODUCTS</th>
                        <th class="py-3.5 px-4">SKU</th>
                        <th class="py-3.5 px-4">PRICE</th>
                        <th class="py-3.5 px-4">CATEGORIES</th>
                        <th class="py-3.5 px-4">ORDER STATUS</th>
                        <th class="py-3.5 px-4">PAYMENT</th>
                        <th class="py-3.5 px-4 text-right">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $product = $firstItem?->product;
                            $imageUrl = $product?->primary_image_url ?? '/images/nkd-logo.jpg';
                            $sku = $product?->sku ?? 'NKD-ORD-' . $order->id;
                            $categoryName = $product?->category?->name ?? 'Aquatics';
                            $otherItemsCount = $order->items->count() - 1;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <!-- #ORDERS -->
                            <td class="py-4 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-emerald-700 hover:underline">
                                    #{{ $order->order_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-sans mt-0.5">
                                    {{ $order->created_at->format('M d, Y') }}
                                </div>
                            </td>

                            <!-- PRODUCTS -->
                            <td class="py-4 px-4 min-w-[220px]">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $imageUrl }}" 
                                         alt="{{ $firstItem?->product_name ?? 'Item' }}" 
                                         class="w-10 h-10 rounded-lg object-cover border border-slate-200 flex-shrink-0 bg-slate-50">
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 truncate max-w-[200px]" title="{{ $firstItem?->product_name ?? 'Order Items' }}">
                                            {{ $firstItem?->product_name ?? 'Store Item' }}
                                        </div>
                                        <div class="text-[11px] text-slate-400">
                                            Qty: {{ $firstItem?->quantity ?? 1 }} 
                                            @if($otherItemsCount > 0)
                                                <span class="inline-block ml-1 bg-slate-100 text-slate-600 px-1.5 py-0.2 rounded text-[10px] font-bold">+{{ $otherItemsCount }} more</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- SKU -->
                            <td class="py-4 px-4 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                                {{ $sku }}
                            </td>

                            <!-- PRICE -->
                            <td class="py-4 px-4 font-extrabold text-slate-900 whitespace-nowrap font-heading text-sm">
                                ₹{{ number_format($order->total_amount, 2) }}
                            </td>

                            <!-- CATEGORIES -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $categoryName }}
                                </span>
                            </td>

                            <!-- ORDER STATUS (Pill badge like Starpath) -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                @php
                                    $statusBadge = match($order->order_status) {
                                        'delivered' => 'bg-emerald-50 text-emerald-700 border-emerald-200 font-bold',
                                        'confirmed' => 'bg-cyan-50 text-cyan-700 border-cyan-200 font-bold',
                                        'processing' => 'bg-blue-50 text-blue-700 border-blue-200 font-bold',
                                        'packed' => 'bg-purple-50 text-purple-700 border-purple-200 font-bold',
                                        'out_for_delivery' => 'bg-indigo-50 text-indigo-700 border-indigo-200 font-bold',
                                        'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200 font-bold',
                                        default => 'bg-amber-50 text-amber-700 border-amber-200 font-bold',
                                    };
                                @endphp
                                <span class="inline-block px-3 py-1 rounded-full text-xs border {{ $statusBadge }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                                </span>
                            </td>

                            <!-- PAYMENT -->
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="text-[11px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $order->payment_method }} • {{ $order->payment_status }}
                                </div>
                            </td>

                            <!-- ACTIONS -->
                            <td class="py-4 px-4 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5" x-data="{ open: false }">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" 
                                       class="p-1.5 text-slate-500 hover:text-emerald-700 hover:bg-slate-100 rounded-lg transition" 
                                       title="View Order Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>

                                    <a href="{{ route('admin.orders.invoice', $order->id) }}" 
                                       target="_blank"
                                       class="p-1.5 text-slate-500 hover:text-blue-700 hover:bg-slate-100 rounded-lg transition" 
                                       title="Print Invoice">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>

                                    <!-- Quick Status Update Dropdown -->
                                    <div class="relative">
                                        <button type="button" @click="open = !open" class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"/></svg>
                                        </button>

                                        <div x-show="open" 
                                             @click.away="open = false" 
                                             x-cloak
                                             class="absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-lg z-30 py-1 text-left text-xs">
                                            <div class="px-3 py-1.5 font-bold text-slate-400 uppercase text-[10px] border-b border-slate-100">
                                                Update Order Status
                                            </div>
                                            @foreach(['confirmed', 'processing', 'packed', 'out_for_delivery', 'delivered', 'cancelled'] as $st)
                                                @if($st !== $order->order_status)
                                                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="order_status" value="{{ $st }}">
                                                        <button type="submit" class="w-full text-left px-3 py-1.5 hover:bg-slate-50 text-slate-700 transition">
                                                            Mark as {{ ucfirst(str_replace('_', ' ', $st)) }}
                                                        </button>
                                                    </form>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">
                                No orders found matching the filter criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
