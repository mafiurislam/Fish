@extends('layouts.app')

@section('title', "Order #{$order->order_number} Details - N.K.D Aquatic Fish")

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <nav class="flex text-xs text-slate-400 gap-2 mb-1">
                <a href="{{ route('account.orders') }}" class="hover:text-emerald-600">&larr; Back to Orders</a>
            </nav>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-extrabold text-slate-900 font-mono">Order #{{ $order->order_number }}</h1>
                <span class="px-3 py-1 rounded-full border text-xs font-bold uppercase {{ $order->status_badge_class }}">
                    {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('account.orders.track', $order->order_number) }}" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-800 font-bold text-xs px-4 py-2.5 rounded-xl transition">
                Track Live 🚚
            </a>
            <a href="{{ route('account.orders.invoice', $order->order_number) }}" target="_blank" class="bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs px-4 py-2.5 rounded-xl transition">
                Print Invoice 🖨️
            </a>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-1">
            <span class="text-slate-400 font-semibold uppercase text-[10px]">Shipping Details</span>
            <div class="font-bold text-slate-900 text-sm">{{ $order->recipient_name }}</div>
            <p class="text-slate-600">{{ $order->full_address }}</p>
            <p class="text-slate-500 font-mono pt-1">Phone: {{ $order->delivery_phone }}</p>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-1">
            <span class="text-slate-400 font-semibold uppercase text-[10px]">Delivery Slot</span>
            <div class="font-bold text-slate-900 text-sm">{{ $order->delivery_date ? $order->delivery_date->format('d M Y') : 'Today' }}</div>
            <p class="text-emerald-700 font-bold">{{ $order->delivery_slot }}</p>
            @if($order->delivery_notes)
                <p class="text-slate-500 italic mt-1">Notes: {{ $order->delivery_notes }}</p>
            @endif
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-1">
            <span class="text-slate-400 font-semibold uppercase text-[10px]">Payment Information</span>
            <div class="font-bold text-slate-900 text-sm uppercase">{{ $order->payment_method }}</div>
            <div class="flex items-center gap-1.5 pt-0.5">
                <span class="w-2 h-2 rounded-full {{ $order->payment_status === 'paid' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                <span class="font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-amber-700' }}">
                    Status: {{ strtoupper($order->payment_status) }}
                </span>
            </div>
            @if($order->payment_transaction_id)
                <p class="text-slate-400 font-mono text-[10px]">Txn ID: {{ $order->payment_transaction_id }}</p>
            @endif
        </div>
    </div>

    <!-- Items Snapshot -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        <h3 class="text-sm font-bold text-slate-800 font-heading">Ordered Grocery Items</h3>
        
        <div class="divide-y divide-slate-100">
            @foreach($order->items as $item)
                <div class="py-3 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset($item->image_url ?? 'images/placeholders/grocery-default.svg') }}" alt="{{ $item->product_name }}" class="w-14 h-14 rounded-xl object-contain bg-slate-50 border border-slate-100 p-1">
                        <div>
                            <div class="font-bold text-slate-900 text-sm">{{ $item->product_name }}</div>
                            <div class="text-slate-500">{{ $item->unit_label }} • Unit Price: ₹{{ number_format($item->unit_price, 2) }}</div>
                            <div class="text-[11px] text-slate-400">Quantity: {{ $item->quantity }}</div>
                        </div>
                    </div>
                    <div class="text-sm font-extrabold text-slate-900">
                        ₹{{ number_format($item->total_price, 2) }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4 border-t border-slate-100 flex justify-end">
            <div class="w-full sm:w-72 space-y-1.5 text-xs text-slate-600">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span class="font-semibold text-slate-800">₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-600 font-bold">
                        <span>Coupon ({{ $order->coupon_code }}):</span>
                        <span>-₹{{ number_format($order->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between">
                    <span>Delivery Charge:</span>
                    <span class="font-semibold">{{ $order->delivery_fee == 0 ? 'FREE' : '₹' . number_format($order->delivery_fee, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>GST (5%):</span>
                    <span class="font-semibold text-slate-800">₹{{ number_format($order->tax_amount, 2) }}</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-slate-900 pt-2 border-t border-slate-200">
                    <span>Total Amount:</span>
                    <span class="text-emerald-700">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancellation Area if applicable -->
    @if($order->canBeCancelledByCustomer())
        <div class="bg-white rounded-3xl border border-rose-100 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
            <div>
                <h4 class="font-bold text-slate-800 text-sm">Need to cancel this order?</h4>
                <p class="text-slate-500">Orders can be cancelled free of charge while in Pending or Confirmed status.</p>
            </div>
            <form action="{{ route('account.orders.cancel', $order->order_number) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                @csrf
                <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold px-4 py-2 rounded-xl border border-rose-200 transition">
                    Cancel Order
                </button>
            </form>
        </div>
    @endif

</div>
@endsection
