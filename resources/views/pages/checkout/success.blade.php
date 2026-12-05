@extends('layouts.app')

@section('title', "Order Confirmed #{$order->order_number} - N.K.D Aquatic Fish")

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">

    <!-- Celebration Card -->
    <div class="bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white rounded-3xl p-8 sm:p-10 text-center shadow-xl relative overflow-hidden">
        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center text-4xl mx-auto mb-4 backdrop-blur-md animate-bounce">
            🎉
        </div>
        <span class="bg-white/20 text-emerald-100 text-xs font-bold uppercase tracking-wider px-3.5 py-1 rounded-full">
            Order Confirmed & Placed
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold mt-3 font-heading">Thank You, {{ $order->customer_name }}!</h1>
        <p class="text-emerald-100 text-sm max-w-md mx-auto mt-2">
            Your order has been received and is being carefully prepared for safe delivery.
        </p>

        <div class="mt-6 inline-block bg-white text-slate-900 rounded-2xl px-5 py-2.5 font-mono text-sm font-bold shadow-md">
            Order Reference: <span class="text-emerald-700 font-black">{{ $order->order_number }}</span>
        </div>
    </div>

    <!-- Order Timeline / Delivery Details -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <h2 class="text-base font-extrabold text-slate-900 font-heading pb-3 border-b border-slate-100">
            Delivery Schedule & Details
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
            <div class="p-4 bg-slate-50 rounded-2xl space-y-1">
                <span class="text-slate-400 font-semibold block uppercase text-[10px]">Estimated Delivery</span>
                <div class="text-sm font-bold text-slate-900">{{ $order->delivery_date ? $order->delivery_date->format('l, d M Y') : 'Today' }}</div>
                <div class="text-emerald-700 font-bold">{{ $order->delivery_slot ?? 'Express Slot' }}</div>
            </div>

            <div class="p-4 bg-slate-50 rounded-2xl space-y-1">
                <span class="text-slate-400 font-semibold block uppercase text-[10px]">Delivery Address</span>
                <div class="font-bold text-slate-900">{{ $order->recipient_name }}</div>
                <div class="text-slate-600 line-clamp-2">{{ $order->full_address }}</div>
                <div class="text-slate-500 font-mono">Ph: {{ $order->delivery_phone }}</div>
            </div>

            <div class="p-4 bg-slate-50 rounded-2xl space-y-1">
                <span class="text-slate-400 font-semibold block uppercase text-[10px]">Payment Details</span>
                <div class="font-bold text-slate-900 uppercase">
                    {{ $order->payment_method === 'upi' ? 'UPI Online (PhonePe / GPay / Paytm)' : strtoupper($order->payment_method) }}
                </div>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="w-2 h-2 rounded-full {{ $order->payment_status === 'paid' ? 'bg-emerald-500' : 'bg-purple-500' }}"></span>
                    <span class="font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-700' : 'text-purple-700' }}">
                        {{ $order->payment_method === 'upi' && $order->payment_status === 'pending' ? 'UPI SUBMITTED' : strtoupper($order->payment_status) }}
                    </span>
                </div>
                @if($order->payment_transaction_id)
                    <div class="text-[11px] font-mono text-slate-600">UTR: {{ $order->payment_transaction_id }}</div>
                @endif
                <div class="text-sm font-extrabold text-slate-900 mt-1">₹{{ number_format($order->total_amount, 2) }}</div>
                @if(is_array($order->payment_payload) && !empty($order->payment_payload['screenshot_url']))
                    <a href="{{ $order->payment_payload['screenshot_url'] }}" target="_blank" class="inline-block text-[11px] font-bold text-purple-700 hover:underline mt-1">
                        🖼️ View Attached Payment Screenshot ↗
                    </a>
                @endif
            </div>
        </div>

        <!-- Ordered Items Snapshot -->
        <div class="pt-4 border-t border-slate-100">
            <h3 class="text-sm font-bold text-slate-800 mb-3">Items in this Delivery</h3>
            <div class="divide-y divide-slate-100">
                @foreach($order->items as $item)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset($item->image_url ?? 'images/placeholders/grocery-default.svg') }}" alt="{{ $item->product_name }}" class="w-12 h-12 rounded-xl object-contain bg-slate-50 p-1 border border-slate-100">
                            <div>
                                <div class="font-bold text-slate-900">{{ $item->product_name }}</div>
                                <div class="text-slate-400">{{ $item->unit_label }} • Qty: {{ $item->quantity }}</div>
                            </div>
                        </div>
                        <div class="text-sm font-bold text-slate-900">
                            ₹{{ number_format($item->total_price, 2) }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="pt-4 border-t border-slate-100 flex justify-end">
            <div class="w-full sm:w-72 space-y-1.5 text-xs text-slate-600">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span class="font-semibold text-slate-800">₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between text-emerald-600 font-bold">
                        <span>Discount:</span>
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

        <!-- Next Action Buttons -->
        <div class="pt-6 border-t border-slate-100 flex flex-wrap gap-3 justify-between items-center">
            <a href="{{ route('home') }}" class="text-xs font-bold text-emerald-600 hover:underline">
                &larr; Return to Store
            </a>

            <div class="flex gap-2">
                @auth
                    <a href="{{ route('account.orders.track', $order->order_number) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold px-4 py-2.5 rounded-xl transition">
                        Track Order Live
                    </a>
                    <a href="{{ route('account.orders.invoice', $order->order_number) }}" target="_blank" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-600/20 transition">
                        Print Invoice 🖨️
                    </a>
                @endauth
            </div>
        </div>
    </div>

</div>
@endsection
