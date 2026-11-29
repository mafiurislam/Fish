@extends('layouts.admin')

@section('title', 'Manage Coupons & Discounts')
@section('admin_title', 'Coupons & Discounts')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h3 class="font-extrabold text-base text-slate-900 font-heading">Promotional Coupons & Discounts</h3>
            <p class="text-xs text-slate-500 mt-0.5">Configure percentage discounts, flat cashbacks, minimum order requirements, and expiry dates.</p>
        </div>
        <a href="{{ route('admin.coupons.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-1.5 self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Create Coupon
        </a>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Coupon Code</th>
                        <th class="py-3.5 px-4">Discount</th>
                        <th class="py-3.5 px-4">Min Order Amount</th>
                        <th class="py-3.5 px-4">Max Cap</th>
                        <th class="py-3.5 px-4">Expiry Date</th>
                        <th class="py-3.5 px-4">Redemptions</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($coupons as $c)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-4 px-4">
                                <div class="font-mono font-bold text-sm text-emerald-700">{{ $c->code }}</div>
                                <div class="text-[11px] text-slate-800 font-medium">{{ $c->title }}</div>
                                @if($c->is_first_order_only)
                                    <span class="inline-block bg-amber-50 text-amber-700 border border-amber-200 px-1.5 py-0.2 rounded text-[9px] font-bold mt-1">1ST ORDER ONLY</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-900 font-mono whitespace-nowrap">
                                @if($c->discount_type === 'percentage')
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded">{{ $c->discount_value }}% OFF</span>
                                @else
                                    <span class="bg-blue-50 text-blue-700 border border-blue-200 px-2 py-0.5 rounded">₹{{ number_format($c->discount_value, 2) }} FLAT</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-mono text-slate-800 whitespace-nowrap">
                                ₹{{ number_format($c->min_order_amount, 2) }}
                            </td>
                            <td class="py-4 px-4 font-mono text-slate-500 whitespace-nowrap">
                                {{ $c->max_discount_amount ? '₹' . number_format($c->max_discount_amount, 2) : 'No Cap' }}
                            </td>
                            <td class="py-4 px-4 text-xs whitespace-nowrap">
                                @if($c->expires_at)
                                    <span class="text-slate-800 font-medium block">{{ $c->expires_at->format('d M Y') }}</span>
                                    @if($c->isExpired())
                                        <span class="text-rose-600 text-[10px] font-bold">Expired</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">Never expires</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap font-mono text-slate-700 font-bold">
                                {{ $c->usages_count }} used
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $c->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                    {{ $c->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.coupons.edit', $c->id) }}" class="text-slate-700 hover:text-emerald-700 font-bold transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.coupons.destroy', $c->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this coupon?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-600 hover:text-rose-700 font-bold ml-2 transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-400">No discount coupons created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
