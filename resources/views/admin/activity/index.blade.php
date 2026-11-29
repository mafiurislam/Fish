@extends('layouts.admin')

@section('title', 'System Activity Logs')
@section('admin_title', 'Staff Activity & Security Audit Trail')

@section('content')
<div class="space-y-6">

    <!-- Filter Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-xs text-slate-400">Chronological history recording sensitive administrative changes, price updates, order adjustments, and logins.</p>

        <form action="{{ route('admin.activity.index') }}" method="GET" class="flex items-center gap-2">
            <input type="text"
                   name="action"
                   value="{{ request('action') }}"
                   placeholder="Filter by action type..."
                   class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white placeholder:text-slate-500 focus:outline-hidden focus:ring-1 focus:ring-emerald-500">
            <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white text-xs px-3 py-2 rounded-xl border border-slate-700">Filter</button>
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950/60 uppercase text-[10px] text-slate-500 font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Staff Member</th>
                        <th class="p-4">Action</th>
                        <th class="p-4">Description</th>
                        <th class="p-4">Subject</th>
                        <th class="p-4">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60 font-mono text-[11px]">
                    @forelse($logs as $l)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4 text-slate-400 font-sans text-xs whitespace-nowrap">
                                {{ $l->created_at->format('d M Y, h:i A') }}
                            </td>
                            <td class="p-4 font-sans font-semibold text-white">
                                {{ $l->user?->name ?? 'System Automated' }}
                            </td>
                            <td class="p-4">
                                <span class="bg-slate-800 text-emerald-400 border border-slate-700 px-2 py-0.5 rounded text-[10px] font-bold">
                                    {{ strtoupper($l->action) }}
                                </span>
                            </td>
                            <td class="p-4 font-sans text-slate-200">
                                {{ $l->description }}
                            </td>
                            <td class="p-4 text-slate-400">
                                @if($l->subject_type)
                                    {{ class_basename($l->subject_type) }} #{{ $l->subject_id }}
                                @else
                                    <span class="text-slate-600">-</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-500">
                                {{ $l->ip_address ?? '127.0.0.1' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-slate-500 font-sans">
                                No activity logs recorded yet.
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
