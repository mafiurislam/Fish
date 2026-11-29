@extends('layouts.admin')

@section('title', 'Inventory Movement Logs')
@section('admin_title', 'Stock Movement & Inventory Audit Logs')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.inventory.index') }}" class="text-xs text-slate-400 hover:text-white flex items-center gap-1 transition">
            ← Back to Inventory Summary
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.inventory.logs') }}" class="text-xs px-3 py-1.5 rounded-xl border border-slate-700 {{ !request('type') ? 'bg-slate-800 text-white font-bold' : 'text-slate-400' }}">All Types</a>
            <a href="{{ route('admin.inventory.logs', ['type' => 'inward']) }}" class="text-xs px-3 py-1.5 rounded-xl border border-slate-700 {{ request('type') === 'inward' ? 'bg-emerald-600 text-white font-bold' : 'text-slate-400' }}">Inward</a>
            <a href="{{ route('admin.inventory.logs', ['type' => 'order_fulfillment']) }}" class="text-xs px-3 py-1.5 rounded-xl border border-slate-700 {{ request('type') === 'order_fulfillment' ? 'bg-blue-600 text-white font-bold' : 'text-slate-400' }}">Order Deductions</a>
            <a href="{{ route('admin.inventory.logs', ['type' => 'spoilage']) }}" class="text-xs px-3 py-1.5 rounded-xl border border-slate-700 {{ request('type') === 'spoilage' ? 'bg-rose-600 text-white font-bold' : 'text-slate-400' }}">Spoilage</a>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950/60 uppercase text-[10px] text-slate-500 font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Product</th>
                        <th class="p-4">Type</th>
                        <th class="p-4">Change</th>
                        <th class="p-4">Balance After</th>
                        <th class="p-4">Reason / Reference</th>
                        <th class="p-4">Staff Member</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 font-mono text-[11px]">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4 text-slate-400 font-sans text-xs">
                                {{ $log->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="p-4 font-sans font-semibold text-white">
                                {{ $log->product?->name }}
                                @if($log->variant)
                                    <span class="block text-[10px] text-slate-400 font-normal">({{ $log->variant->name }})</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($log->type === 'inward')
                                    <span class="bg-emerald-950/60 text-emerald-400 border border-emerald-800 px-2 py-0.5 rounded text-[10px] font-bold font-sans">INWARD</span>
                                @elseif($log->type === 'spoilage')
                                    <span class="bg-rose-950/60 text-rose-400 border border-rose-800 px-2 py-0.5 rounded text-[10px] font-bold font-sans">SPOILAGE</span>
                                @elseif($log->type === 'order_fulfillment')
                                    <span class="bg-blue-950/60 text-blue-400 border border-blue-800 px-2 py-0.5 rounded text-[10px] font-bold font-sans">ORDER DEDUCT</span>
                                @else
                                    <span class="bg-slate-800 text-slate-300 border border-slate-700 px-2 py-0.5 rounded text-[10px] font-bold font-sans">{{ strtoupper($log->type) }}</span>
                                @endif
                            </td>
                            <td class="p-4 font-bold text-sm {{ $log->quantity_change > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                {{ $log->quantity_change > 0 ? '+' : '' }}{{ $log->quantity_change }}
                            </td>
                            <td class="p-4 text-slate-200">
                                {{ $log->stock_after }}
                            </td>
                            <td class="p-4 font-sans text-slate-400">
                                {{ $log->reason }}
                                @if($log->reference_id)
                                    <span class="text-slate-500 font-mono text-[10px] block">Ref: #{{ $log->reference_id }}</span>
                                @endif
                            </td>
                            <td class="p-4 font-sans text-slate-300">
                                {{ $log->user?->name ?? 'Automated Trigger' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500 font-sans">
                                No stock movement records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
