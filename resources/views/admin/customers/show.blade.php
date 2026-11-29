@extends('layouts.admin')

@section('title', 'Customer: ' . $customer->name)
@section('admin_title', 'Customer Profile: ' . $customer->name)

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.customers.index') }}" class="text-xs text-slate-500 hover:text-emerald-700 flex items-center gap-1 font-bold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Back to Customer Directory
        </a>
        <form action="{{ route('admin.customers.toggle', $customer) }}" method="POST">
            @csrf
            <button type="submit" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $customer->is_active ? 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' }}">
                {{ $customer->is_active ? 'Suspend Account' : 'Reactivate Account' }}
            </button>
        </form>
    </div>

    <!-- Customer Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xl border border-emerald-200 flex-shrink-0">
                {{ strtoupper(substr($customer->name, 0, 2)) }}
            </div>
            <div class="min-w-0">
                <h3 class="font-extrabold text-slate-900 text-base font-heading truncate">{{ $customer->name }}</h3>
                <div class="text-xs text-slate-500 truncate">{{ $customer->email }}</div>
                <div class="text-xs font-mono text-slate-700 font-semibold mt-1">{{ $customer->phone ?? 'No phone' }}</div>
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs">
            <div class="text-xs font-semibold text-slate-500">Order History & Spending</div>
            <div class="text-2xl font-black text-slate-900 font-heading mt-1">{{ $customer->orders->count() }} Orders</div>
            <div class="text-xs text-emerald-700 font-bold mt-1">
                Total Purchase: ₹{{ number_format($customer->orders->where('order_status', '!=', 'cancelled')->sum('total_amount'), 2) }}
            </div>
        </div>

        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs">
            <div class="text-xs font-semibold text-slate-500">Account Details</div>
            <div class="text-xs text-slate-600 mt-2 space-y-1">
                <div>Joined: <strong class="text-slate-900">{{ $customer->created_at->format('d M Y') }}</strong></div>
                <div>Status: <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">{{ $customer->is_active ? 'Active' : 'Suspended' }}</span></div>
                <div>Wishlist: <span class="font-bold text-slate-900">{{ $customer->wishlistProducts->count() }} items</span></div>
            </div>
        </div>
    </div>

    <!-- Saved Delivery Addresses -->
    <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-xs space-y-4">
        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 flex items-center gap-2">
            <span>📍</span> Customer Address Book ({{ $customer->addresses->count() }})
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($customer->addresses as $addr)
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs space-y-1 relative">
                    @if($addr->is_default)
                        <span class="absolute top-3 right-3 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">DEFAULT</span>
                    @endif
                    <div class="font-bold text-slate-900">{{ $addr->recipient_name }} ({{ $addr->type ?? 'Home' }})</div>
                    <div class="text-slate-600">{{ $addr->address_line1 }}</div>
                    @if($addr->address_line2) <div class="text-slate-600">{{ $addr->address_line2 }}</div> @endif
                    <div class="text-slate-800 font-semibold">{{ $addr->city }}, {{ $addr->state }} - <span class="font-mono font-bold">{{ $addr->pincode }}</span></div>
                    <div class="text-slate-500 font-mono pt-1">Phone: {{ $addr->phone }}</div>
                </div>
            @empty
                <div class="col-span-2 text-slate-400 text-xs italic py-4 text-center">
                    No delivery addresses added yet.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Order History Table -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h4 class="font-bold text-sm text-slate-900 font-heading">Order History</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80">
                    <tr>
                        <th class="p-3.5">Order #</th>
                        <th class="p-3.5">Date</th>
                        <th class="p-3.5">Items</th>
                        <th class="p-3.5">Total Amount</th>
                        <th class="p-3.5">Payment</th>
                        <th class="p-3.5">Status</th>
                        <th class="p-3.5 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customer->orders as $ord)
                        <tr class="hover:bg-slate-50/70">
                            <td class="p-3.5 font-mono font-bold text-slate-900">#{{ $ord->order_number }}</td>
                            <td class="p-3.5 text-slate-500">{{ $ord->created_at->format('d M Y') }}</td>
                            <td class="p-3.5">{{ $ord->items->count() }} items</td>
                            <td class="p-3.5 font-extrabold text-slate-900">₹{{ number_format($ord->total_amount, 2) }}</td>
                            <td class="p-3.5 uppercase font-bold text-[10px] {{ $ord->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }}">
                                {{ $ord->payment_method }} • {{ $ord->payment_status }}
                            </td>
                            <td class="p-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border bg-slate-50 text-slate-700 border-slate-200">
                                    {{ str_replace('_', ' ', $ord->order_status) }}
                                </span>
                            </td>
                            <td class="p-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $ord->id) }}" class="text-emerald-700 hover:underline font-bold">
                                    Details &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-slate-400">No orders placed by this customer yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
