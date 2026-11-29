@extends('layouts.admin')

@section('title', 'Customer Management')
@section('admin_title', 'Customers')

@section('content')
<div class="space-y-6">

    <!-- Search & Filter Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Customer Directory</h3>
            <p class="text-xs text-slate-500 mt-0.5">Manage registered shoppers, addresses, order history, and lifetime spending.</p>
        </div>

        <form action="{{ route('admin.customers.index') }}" method="GET" class="flex items-center gap-2">
            <div class="relative">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search name, email, phone..."
                       class="bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-3.5 py-2 rounded-xl transition shadow-xs">
                Search
            </button>
            @if(request('search'))
                <a href="{{ route('admin.customers.index') }}" class="p-2 text-slate-400 hover:text-slate-600 bg-slate-100 rounded-xl">
                    ✕
                </a>
            @endif
        </form>
    </div>

    <!-- Customers Table -->
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Customer Name</th>
                        <th class="py-3.5 px-4">Mobile & Email</th>
                        <th class="py-3.5 px-4">Customer Address</th>
                        <th class="py-3.5 px-4">Order History</th>
                        <th class="py-3.5 px-4">Total Purchase Amount</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($customers as $cust)
                        @php
                            $primaryAddress = $cust->addresses->first();
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-xs border border-emerald-200 flex-shrink-0">
                                        {{ strtoupper(substr($cust->name, 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 truncate">{{ $cust->name }}</div>
                                        <div class="text-[10px] text-slate-400">Customer ID #{{ $cust->id }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-medium text-slate-800">{{ $cust->email }}</div>
                                <div class="text-[11px] font-mono text-slate-500 mt-0.5">{{ $cust->phone ?? 'Not provided' }}</div>
                            </td>

                            <td class="py-4 px-4 max-w-[200px]">
                                @if($primaryAddress)
                                    <div class="truncate text-slate-700" title="{{ $primaryAddress->address_line1 }}, {{ $primaryAddress->city }}">
                                        {{ $primaryAddress->address_line1 }}, {{ $primaryAddress->city }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-mono">PIN: {{ $primaryAddress->pincode }}</div>
                                @else
                                    <span class="text-slate-400 italic">No saved address</span>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $cust->orders_count }} orders
                                </span>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-extrabold text-slate-900 font-heading text-sm">
                                    ₹{{ number_format($cust->total_spent ?? 0, 2) }}
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $cust->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                    {{ $cust->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td class="py-4 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.customers.show', $cust->id) }}" class="text-slate-700 hover:text-emerald-700 font-bold transition">
                                    View Details
                                </a>
                                <form action="{{ route('admin.customers.toggle-active', $cust->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-slate-400 hover:text-slate-700 text-xs ml-2">
                                        {{ $cust->is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">No customers found matching search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
