@extends('layouts.app')

@section('title', 'My Orders - N.K.D Aquatic Fish')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <nav class="flex text-xs text-slate-400 gap-2 mb-1">
                <a href="{{ route('account.dashboard') }}" class="hover:text-emerald-600">Dashboard</a>
                <span>/</span>
                <span class="text-slate-700 font-semibold">Orders</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-slate-900 font-heading">Order History & Tracking</h1>
        </div>
    </div>

    @if($orders->count() > 0)
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4">
                    
                    <!-- Header Info -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-100 gap-2 text-xs">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="font-extrabold text-sm text-slate-900 font-mono">{{ $order->order_number }}</span>
                            <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold uppercase {{ $order->status_badge_class }}">
                                {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                            </span>
                            <span class="text-slate-400">•</span>
                            <span class="text-slate-500">Ordered: {{ $order->created_at->format('d M Y, h:i A') }}</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold text-slate-500">Total:</span>
                            <span class="text-base font-extrabold text-slate-900">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <!-- Items Preview -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-3 p-2 bg-slate-50 rounded-2xl text-xs">
                                <img src="{{ asset($item->image_url ?? 'images/placeholders/grocery-default.svg') }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-xl object-contain bg-white border border-slate-100 p-1">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 truncate">{{ $item->product_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $item->unit_label }} • Qty: {{ $item->quantity }} • ₹{{ $item->total_price }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Footer Actions -->
                    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="text-slate-500">
                            🛵 Delivery: <span class="font-bold text-slate-700">{{ $order->delivery_slot }}</span> on <span class="font-semibold">{{ $order->delivery_date ? $order->delivery_date->format('d M Y') : 'Today' }}</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('account.orders.track', $order->order_number) }}" class="px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold transition">
                                Track Order Live 🚚
                            </a>
                            <a href="{{ route('account.orders.show', $order->order_number) }}" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold transition">
                                Order Details
                            </a>
                            <a href="{{ route('account.orders.invoice', $order->order_number) }}" target="_blank" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold transition">
                                Invoice 🖨️
                            </a>
                            <form action="{{ route('account.orders.reorder', $order->order_number) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">
                                    Reorder 🔁
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @endforeach

            <div>
                {{ $orders->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center text-xs text-slate-500">
            You haven't placed any orders yet.
            <div class="mt-3">
                <a href="{{ route('products.index') }}" class="inline-block bg-emerald-600 text-white font-bold px-4 py-2 rounded-xl">Shop Groceries</a>
            </div>
        </div>
    @endif

</div>
@endsection
