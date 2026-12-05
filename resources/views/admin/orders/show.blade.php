@extends('layouts.admin')

@section('title', 'Order #' . $order->order_number)
@section('admin_title', 'Order Details: #' . $order->order_number)

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-slate-500 hover:text-emerald-700 flex items-center gap-1 font-bold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Orders
            </a>
            <span class="text-slate-300">|</span>
            <span class="text-xs text-slate-500">Placed on <strong class="text-slate-800">{{ $order->created_at->format('d M Y, h:i A') }}</strong></span>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 shadow-2xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print Invoice
            </a>
            <a href="{{ route('admin.orders.packing-slip', $order) }}" target="_blank" class="bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold px-3 py-2 rounded-xl border border-slate-200 shadow-2xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Packing Slip
            </a>
        </div>
    </div>

    <!-- Main Grid: Left 2 Cols Details, Right 1 Col Controls -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Cols: Order Items & Customer Details -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Order Items Table -->
            <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2 font-heading">
                        <span>🛒</span> Ordered Products ({{ $order->items->count() }})
                    </h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                            <tr>
                                <th class="p-4">Product</th>
                                <th class="p-4">Unit / Variant</th>
                                <th class="p-4">Price</th>
                                <th class="p-4">Qty</th>
                                <th class="p-4 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg bg-slate-100 border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                                                @if($item->product_image)
                                                    <img src="{{ $item->product_image }}" class="w-full h-full object-cover">
                                                @else
                                                    <img src="/images/nkd-logo.jpg" class="w-full h-full object-cover">
                                                @endif
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900">{{ $item->product_name }}</div>
                                                @if($item->sku)
                                                    <div class="text-[10px] font-mono text-slate-400">SKU: {{ $item->sku }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4 text-slate-600">
                                        {{ $item->unit_name }}
                                        @if($item->weight_kg)
                                            <span class="block text-[10px] text-slate-400">({{ $item->weight_kg * 1000 }}g)</span>
                                        @endif
                                    </td>
                                    <td class="p-4 font-mono text-slate-800">
                                        ₹{{ number_format($item->unit_price, 2) }}
                                    </td>
                                    <td class="p-4 font-bold text-slate-900 font-mono">
                                        × {{ $item->quantity }}
                                    </td>
                                    <td class="p-4 text-right font-extrabold text-slate-900 font-mono">
                                        ₹{{ number_format($item->total_price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Financial Calculation Breakdown -->
                <div class="p-5 bg-slate-50/60 border-t border-slate-100 flex justify-end">
                    <div class="w-full sm:w-72 space-y-2.5 text-xs">
                        <div class="flex justify-between text-slate-500">
                            <span>Subtotal:</span>
                            <span class="font-mono font-semibold text-slate-800">₹{{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between text-emerald-600 font-semibold">
                                <span>Discount ({{ $order->coupon_code }}):</span>
                                <span class="font-mono">-₹{{ number_format($order->discount_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-slate-500">
                            <span>Delivery Charges:</span>
                            <span class="font-mono font-semibold text-slate-800">
                                {{ $order->delivery_fee > 0 ? '₹' . number_format($order->delivery_fee, 2) : 'FREE' }}
                            </span>
                        </div>
                        @if($order->tax_amount > 0)
                            <div class="flex justify-between text-slate-500">
                                <span>GST / Tax:</span>
                                <span class="font-mono font-semibold text-slate-800">₹{{ number_format($order->tax_amount, 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-base font-extrabold text-slate-900 pt-3 border-t border-slate-200">
                            <span>Grand Total:</span>
                            <span class="text-emerald-700 font-mono">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer & Delivery Address Card -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Customer Information
                    </h4>
                    <div class="space-y-1.5 text-xs">
                        <div class="font-bold text-slate-900 text-sm">{{ $order->customer_name }}</div>
                        <div class="text-slate-500">{{ $order->customer_email }}</div>
                        <div class="text-slate-700 font-mono font-semibold">{{ $order->customer_phone }}</div>
                        @if($order->user_id)
                            <span class="inline-block mt-2 bg-emerald-50 text-emerald-700 border border-emerald-200 px-2.5 py-0.5 rounded-full text-[11px] font-bold">
                                Registered User (ID: #{{ $order->user_id }})
                            </span>
                        @else
                            <span class="inline-block mt-2 bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full text-[11px] font-semibold">
                                Guest Customer
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Delivery Address & Slot
                    </h4>
                    <div class="space-y-1 text-xs text-slate-600">
                        <div>{{ $order->address_line1 }}</div>
                        @if($order->address_line2)
                            <div>{{ $order->address_line2 }}</div>
                        @endif
                        @if($order->landmark)
                            <div class="text-slate-400">Landmark: {{ $order->landmark }}</div>
                        @endif
                        <div class="font-medium text-slate-800">{{ $order->city }}, {{ $order->state }} - <span class="font-bold text-slate-900 font-mono">{{ $order->pincode }}</span></div>
                        <div class="pt-2 text-emerald-700 font-semibold">
                            🗓️ Delivery Slot: {{ $order->delivery_date?->format('d M Y') }} ({{ $order->delivery_slot_title }})
                        </div>
                        @if($order->delivery_notes)
                            <div class="mt-2 p-2.5 bg-slate-50 rounded-xl text-slate-500 text-[11px] border border-slate-200">
                                💬 Note: {{ $order->delivery_notes }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status History Audit Trail -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Order Status History & Audit Trail</h4>
                <div class="space-y-3">
                    @forelse($order->statusHistories as $history)
                        <div class="flex items-start gap-3 text-xs bg-slate-50 p-3.5 rounded-xl border border-slate-200/60">
                            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 mt-1 flex-shrink-0"></div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-slate-900 uppercase text-[11px]">
                                        {{ str_replace('_', ' ', $history->status) }}
                                    </span>
                                    <span class="text-slate-400 text-[10px]">
                                        {{ $history->created_at->format('d M Y, h:i A') }}
                                    </span>
                                </div>
                                <div class="text-slate-600 text-[11px] mt-0.5">
                                    {{ $history->comment ?? 'Status transitioned' }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-1">
                                    Updated by: {{ $history->changedByUser?->name ?? 'System Action' }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-slate-400 text-xs italic">No status history logged yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Col: Management Controls -->
        <div class="space-y-6">

            <!-- Transition Order Status Form -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Order Status</h4>
                    <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                        {{ str_replace('_', ' ', $order->order_status) }}
                    </span>
                </div>

                @if(!empty($allowedTransitions))
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-3 pt-2">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Permitted Next Status</label>
                            <select name="order_status" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                                @foreach($allowedTransitions as $status)
                                    <option value="{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Status Note / Reason</label>
                            <input type="text" name="comment" placeholder="e.g. Dispatched with courier partner" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2.5 rounded-xl transition shadow-xs">
                            Update Order Status
                        </button>
                    </form>
                @else
                    <div class="p-3 bg-slate-50 rounded-xl text-slate-500 text-xs text-center border border-slate-200">
                        Order is in completed or terminal state (<strong class="text-slate-800">{{ $order->order_status }}</strong>).
                    </div>
                @endif
            </div>

            <!-- Payment Management Form -->
            <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Payment Status</h4>
                    <span class="uppercase text-xs font-bold px-2.5 py-0.5 rounded-full {{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        {{ $order->payment_status }}
                    </span>
                </div>

                <div class="text-xs text-slate-600 space-y-1.5">
                    <div>Payment Method: <span class="font-bold text-slate-900 uppercase">{{ $order->payment_method }}</span></div>
                    <div>Transaction Ref / UTR: <span class="font-mono text-slate-800 font-semibold">{{ $order->payment_transaction_id ?? 'None' }}</span></div>
                    @if(is_array($order->payment_payload) && !empty($order->payment_payload['upi_app']))
                        <div>UPI App Used: <span class="font-bold text-purple-700 uppercase">{{ str_replace('_', ' ', $order->payment_payload['upi_app']) }}</span></div>
                    @endif
                    @if(is_array($order->payment_payload) && !empty($order->payment_payload['upi_id']))
                        <div>Paid To UPI: <span class="font-mono text-slate-700">{{ $order->payment_payload['upi_id'] }}</span></div>
                    @endif
                    @if(is_array($order->payment_payload) && !empty($order->payment_payload['screenshot_url']))
                        <div class="pt-2">
                            <span class="block text-[11px] font-bold text-slate-700 mb-1.5">Payment Screenshot Proof:</span>
                            <a href="{{ $order->payment_payload['screenshot_url'] }}" target="_blank" class="block rounded-xl overflow-hidden border border-slate-200 hover:border-emerald-500 transition">
                                <img src="{{ $order->payment_payload['screenshot_url'] }}" alt="Payment Screenshot" class="w-full max-h-56 object-contain bg-slate-50">
                            </a>
                            <a href="{{ $order->payment_payload['screenshot_url'] }}" target="_blank" class="inline-block mt-1.5 text-[11px] font-bold text-emerald-700 hover:underline">
                                🔍 Open Full Screenshot ↗
                            </a>
                        </div>
                    @endif
                </div>

                <form action="{{ route('admin.orders.payment-status', $order) }}" method="POST" class="space-y-3 pt-3 border-t border-slate-100">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Update Payment Status</label>
                        <select name="payment_status" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-hidden">
                            <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Mark as Paid</option>
                            <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Mark as Failed</option>
                            <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Mark as Refunded</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Transaction Ref / UTR</label>
                        <input type="text" name="transaction_id" value="{{ $order->payment_transaction_id }}" placeholder="e.g. UPI-1234567890" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:outline-hidden">
                    </div>
                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold py-2.5 rounded-xl transition shadow-xs">
                        Save Payment Status
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
