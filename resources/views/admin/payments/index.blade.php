@extends('layouts.admin')

@section('title', 'Payment Management')
@section('admin_title', 'Payment Gateways & Transaction History')

@section('content')
<div class="space-y-6">

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Paid -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>Total Collected</span>
                <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold">₹</span>
            </div>
            <div class="text-2xl font-black text-slate-900 mt-2 font-heading">
                ₹{{ number_format($totalPaid, 2) }}
            </div>
            <div class="text-[11px] text-emerald-600 font-medium mt-1">
                {{ $counts['paid'] }} successful payments
            </div>
        </div>

        <!-- Online & UPI Collected -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>Online & UPI Paid</span>
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-sm">💳</span>
            </div>
            <div class="text-2xl font-black text-slate-900 mt-2 font-heading">
                ₹{{ number_format($onlinePaid, 2) }}
            </div>
            <div class="text-[11px] text-blue-600 font-medium mt-1">
                Instant digital settlement
            </div>
        </div>

        <!-- COD Pending Collection -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>COD Pending Collection</span>
                <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm">💵</span>
            </div>
            <div class="text-2xl font-black text-amber-600 mt-2 font-heading">
                ₹{{ number_format($codPending, 2) }}
            </div>
            <div class="text-[11px] text-slate-500 mt-1">
                Due upon doorstep delivery
            </div>
        </div>

        <!-- Refunded / Failed -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-semibold">
                <span>Refunded & Failed</span>
                <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-sm">↺</span>
            </div>
            <div class="text-2xl font-black text-rose-600 mt-2 font-heading">
                ₹{{ number_format($refundedAmount, 2) }}
            </div>
            <div class="text-[11px] text-slate-500 mt-1">
                {{ $counts['refunded'] }} refunds • {{ $counts['failed'] }} failed
            </div>
        </div>
    </div>

    <!-- Payment Gateways & Methods Setup Card -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <h3 class="font-bold text-slate-900 text-base font-heading">Payment Gateways & Methods Configuration</h3>
                <p class="text-xs text-slate-500 mt-0.5">Control Cash on Delivery (COD), UPI Direct, and Razorpay online payment integration</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Active Gateways
            </span>
        </div>

        <form action="{{ route('admin.payments.settings') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- 1. Cash on Delivery (COD) -->
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/80 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-lg">💵</div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Cash on Delivery</h4>
                                <p class="text-[11px] text-slate-500">Pay cash upon delivery</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="enable_cod" value="1" {{ ($settings['enable_cod'] ?? '0') == '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Allow customers to pay via physical cash or UPI upon package inspection. Verified for local & express shipments.
                    </p>
                </div>

                <!-- 2. UPI Direct Payment -->
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/80 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-purple-100 text-purple-800 flex items-center justify-center text-lg">📱</div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Direct UPI & QR</h4>
                                <p class="text-[11px] text-slate-500">Google Pay, PhonePe, Paytm</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="enable_upi" value="1" {{ ($settings['enable_upi'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div class="space-y-2 text-xs">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Merchant UPI ID / VPA</label>
                            <input type="text" name="upi_id" value="{{ $settings['upi_id'] ?? \App\Support\UpiConfig::DEFAULT_UPI_ID }}" placeholder="e.g. 8101606592@axl" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-hidden font-mono">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Payee Name</label>
                            <input type="text" name="upi_payee_name" value="{{ $settings['upi_payee_name'] ?? \App\Support\UpiConfig::DEFAULT_PAYEE_NAME }}" placeholder="NILKUMAR DAS" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-hidden">
                        </div>
                        <div class="pt-1 flex items-center gap-2.5 bg-white border border-purple-200 rounded-xl p-2">
                            <img src="{{ \App\Support\UpiConfig::staticQrUrl() }}" alt="UPI QR Scanner" class="w-12 h-12 rounded-lg object-contain border border-slate-100">
                            <div class="text-[11px] leading-snug">
                                <div class="font-bold text-purple-900">Active Dynamic QR Enabled</div>
                                <div class="text-slate-500">Auto-fills product price for PhonePe, GPay, Paytm &amp; BHIM.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3. Razorpay Online Gateway -->
                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/80 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center text-lg">⚡</div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Razorpay Integration</h4>
                                <p class="text-[11px] text-slate-500">Cards, NetBanking, Wallets</p>
                            </div>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="enable_online_payment" value="1" {{ ($settings['enable_online_payment'] ?? '1') == '1' ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-hidden rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-600"></div>
                        </label>
                    </div>
                    <div class="space-y-2 text-xs">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Razorpay Key ID</label>
                            <input type="text" name="razorpay_key_id" value="{{ $settings['razorpay_key_id'] ?? '' }}" placeholder="rzp_test_..." class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-hidden font-mono">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Razorpay Key Secret</label>
                            <input type="password" name="razorpay_key_secret" value="{{ $settings['razorpay_key_secret'] ?? '' }}" placeholder="••••••••••••" class="w-full bg-white border border-slate-300 rounded-xl px-3 py-2 text-xs text-slate-800 focus:ring-2 focus:ring-emerald-500 outline-hidden font-mono">
                        </div>
                    </div>
                </div>

            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-md transition flex items-center gap-1.5">
                    <span>💾</span> Save Payment Configurations
                </button>
            </div>
        </form>
    </div>

    <!-- Transaction History Table Header & Filters -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-slate-900 text-lg font-heading">Transaction History</h3>
                <p class="text-xs text-slate-500">Real-time payment logs, status verifications, and order settlement records</p>
            </div>

            <!-- Status Tabs -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 text-xs">
                <a href="{{ route('admin.payments.index') }}" class="px-3 py-1.5 rounded-xl border transition whitespace-nowrap {{ !request('payment_status') ? 'bg-slate-900 text-white font-bold border-slate-900' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200' }}">
                    All ({{ $counts['all'] }})
                </a>
                <a href="{{ route('admin.payments.index', ['payment_status' => 'paid']) }}" class="px-3 py-1.5 rounded-xl border transition whitespace-nowrap {{ request('payment_status') === 'paid' ? 'bg-emerald-600 text-white font-bold border-emerald-600' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200' }}">
                    Paid ({{ $counts['paid'] }})
                </a>
                <a href="{{ route('admin.payments.index', ['payment_status' => 'pending']) }}" class="px-3 py-1.5 rounded-xl border transition whitespace-nowrap {{ request('payment_status') === 'pending' ? 'bg-amber-600 text-white font-bold border-amber-600' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200' }}">
                    Pending ({{ $counts['pending'] }})
                </a>
                <a href="{{ route('admin.payments.index', ['payment_status' => 'failed']) }}" class="px-3 py-1.5 rounded-xl border transition whitespace-nowrap {{ request('payment_status') === 'failed' ? 'bg-rose-600 text-white font-bold border-rose-600' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200' }}">
                    Failed ({{ $counts['failed'] }})
                </a>
                <a href="{{ route('admin.payments.index', ['payment_status' => 'refunded']) }}" class="px-3 py-1.5 rounded-xl border transition whitespace-nowrap {{ request('payment_status') === 'refunded' ? 'bg-purple-600 text-white font-bold border-purple-600' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200' }}">
                    Refunded ({{ $counts['refunded'] }})
                </a>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
            <form action="{{ route('admin.payments.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                @if(request('payment_status'))
                    <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
                @endif

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search Order #, Transaction ID, Customer..."
                       class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden">

                <select name="payment_method" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden">
                    <option value="">All Payment Methods</option>
                    <option value="cod" {{ request('payment_method') === 'cod' ? 'selected' : '' }}>Cash on Delivery (COD)</option>
                    <option value="upi" {{ request('payment_method') === 'upi' ? 'selected' : '' }}>UPI Payment</option>
                    <option value="online" {{ request('payment_method') === 'online' ? 'selected' : '' }}>Online Card / NetBanking</option>
                    <option value="razorpay" {{ request('payment_method') === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                </select>

                <input type="date"
                       name="date"
                       value="{{ request('date') }}"
                       class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500 outline-hidden">

                <div class="flex items-center gap-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-2 rounded-xl transition">
                        Filter Transactions
                    </button>
                    <a href="{{ route('admin.payments.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs rounded-xl font-medium transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="p-4">Transaction / Ref</th>
                            <th class="p-4">Order #</th>
                            <th class="p-4">Customer</th>
                            <th class="p-4">Payment Method</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Payment Status</th>
                            <th class="p-4">Date</th>
                            <th class="p-4 text-right">Update Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($transactions as $txn)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="p-4 font-mono font-bold text-slate-800">
                                    <div>{{ $txn->payment_transaction_id ?: 'TXN-' . strtoupper(substr(md5($txn->id . $txn->order_number), 0, 10)) }}</div>
                                    @if(is_array($txn->payment_payload) && !empty($txn->payment_payload['screenshot_url']))
                                        <a href="{{ $txn->payment_payload['screenshot_url'] }}" target="_blank" class="inline-flex items-center gap-1 mt-1 text-[10px] font-sans font-bold text-purple-700 hover:underline">
                                            🖼️ View Screenshot
                                        </a>
                                    @endif
                                </td>
                                <td class="p-4 font-mono font-bold text-emerald-600">
                                    <a href="{{ route('admin.orders.show', $txn) }}" class="hover:underline">
                                        #{{ $txn->order_number }}
                                    </a>
                                </td>
                                <td class="p-4">
                                    <div class="font-bold text-slate-900">{{ $txn->customer_name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $txn->customer_phone }}</div>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                        @if($txn->payment_method === 'cod')
                                            💵 COD
                                        @elseif($txn->payment_method === 'upi')
                                            📱 UPI
                                        @else
                                            💳 {{ strtoupper($txn->payment_method) }}
                                        @endif
                                    </span>
                                </td>
                                <td class="p-4 font-bold text-slate-900 text-sm">
                                    ₹{{ number_format($txn->total_amount, 2) }}
                                </td>
                                <td class="p-4">
                                    @if($txn->payment_status === 'paid')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                            ✓ Paid
                                        </span>
                                    @elseif($txn->payment_status === 'pending')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                            ⏳ Pending
                                        </span>
                                    @elseif($txn->payment_status === 'failed')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800">
                                            ✕ Failed
                                        </span>
                                    @elseif($txn->payment_status === 'refunded')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-100 text-purple-800">
                                            ↺ Refunded
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-[11px] text-slate-400 whitespace-nowrap">
                                    {{ $txn->created_at->format('d M Y, h:i A') }}
                                </td>
                                <td class="p-4 text-right">
                                    <form action="{{ route('admin.payments.status', $txn) }}" method="POST" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        <select name="payment_status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-lg px-2 py-1 text-xs text-slate-700 font-semibold focus:outline-hidden focus:ring-1 focus:ring-emerald-500">
                                            <option value="pending" {{ $txn->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="paid" {{ $txn->payment_status === 'paid' ? 'selected' : '' }}>Mark Paid</option>
                                            <option value="failed" {{ $txn->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                                            <option value="refunded" {{ $txn->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-slate-400">
                                    No payment transactions found matching the selected criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transactions->hasPages())
                <div class="p-4 border-t border-slate-100">
                    {{ $transactions->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
