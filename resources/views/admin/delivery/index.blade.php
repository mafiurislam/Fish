@extends('layouts.admin')

@section('title', 'Delivery Areas & Slots')
@section('admin_title', 'Delivery Zones, PIN Codes & Time Slots')

@section('content')
<div class="space-y-8" x-data="{ pinModal: false, slotModal: false }">

    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-xs text-slate-400">Configure serviceable PIN codes, custom delivery charges, free delivery thresholds, and hourly delivery slots.</p>
        <div class="flex items-center gap-2">
            <button @click="pinModal = true" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-3.5 py-2 rounded-xl shadow-md transition flex items-center gap-1.5">
                <span>+</span> Add PIN Code
            </button>
            <button @click="slotModal = true" class="bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs px-3.5 py-2 rounded-xl shadow-md transition flex items-center gap-1.5">
                <span>+</span> Add Time Slot
            </button>
        </div>
    </div>

    <!-- Section 1: Serviceable PIN Codes -->
    <div class="space-y-3">
        <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
            <span>📍</span> Serviceable Delivery PIN Codes ({{ $pincodes->total() }})
        </h3>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="bg-slate-950/60 uppercase text-[10px] text-slate-500 font-bold border-b border-slate-800">
                        <tr>
                            <th class="p-4">PIN Code</th>
                            <th class="p-4">Area / Locality</th>
                            <th class="p-4">City / State</th>
                            <th class="p-4">Delivery Fee</th>
                            <th class="p-4">Free Over</th>
                            <th class="p-4">Min Order</th>
                            <th class="p-4">Est. Time</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($pincodes as $p)
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="p-4 font-mono font-bold text-white text-sm">
                                    {{ $p->pincode }}
                                </td>
                                <td class="p-4 font-semibold text-slate-200">
                                    {{ $p->area_name }}
                                </td>
                                <td class="p-4 text-slate-400">
                                    {{ $p->city }}, {{ $p->state }}
                                </td>
                                <td class="p-4 font-mono font-bold text-white">
                                    {{ $p->delivery_charge > 0 ? '₹' . number_format($p->delivery_charge, 2) : 'FREE' }}
                                </td>
                                <td class="p-4 font-mono text-emerald-400 font-semibold">
                                    ₹{{ number_format($p->free_delivery_threshold, 2) }}
                                </td>
                                <td class="p-4 font-mono text-slate-400">
                                    ₹{{ number_format($p->min_order_amount, 2) }}
                                </td>
                                <td class="p-4 text-slate-300">
                                    {{ $p->estimated_delivery_hours }} hr(s)
                                </td>
                                <td class="p-4">
                                    @if($p->is_active)
                                        <span class="bg-emerald-950/60 text-emerald-400 border border-emerald-800 px-2 py-0.5 rounded-full text-[10px] font-bold">ACTIVE</span>
                                    @else
                                        <span class="bg-slate-800 text-slate-500 border border-slate-700 px-2 py-0.5 rounded-full text-[10px] font-bold">DISABLED</span>
                                    @endif
                                </td>
                                <td class="p-4 text-right">
                                    <form action="{{ route('admin.delivery.pincodes.destroy', $p) }}" method="POST" onsubmit="return confirm('Remove PIN {{ $p->pincode }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 hover:bg-rose-950/40 rounded-lg text-slate-500 hover:text-rose-400 transition" title="Delete">
                                            🗑️
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="p-8 text-center text-slate-500">
                                    No serviceable PIN codes added yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pincodes->hasPages())
                <div class="p-4 border-t border-slate-800">
                    {{ $pincodes->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Section 2: Delivery Slots -->
    <div class="space-y-3">
        <h3 class="text-sm font-bold text-white uppercase tracking-wider flex items-center gap-2">
            <span>⏰</span> Configured Daily Delivery Slots ({{ $slots->count() }})
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($slots as $s)
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-4 shadow-xs flex flex-col justify-between space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-white text-xs">{{ $s->slot_name }}</span>
                        @if($s->is_active)
                            <span class="bg-emerald-950/60 text-emerald-400 border border-emerald-800 px-2 py-0.5 rounded-full text-[9px] font-bold">ACTIVE</span>
                        @else
                            <span class="bg-slate-800 text-slate-500 border border-slate-700 px-2 py-0.5 rounded-full text-[9px] font-bold">DISABLED</span>
                        @endif
                    </div>
                    <div class="font-mono text-sm text-emerald-400 font-bold">
                        {{ $s->start_time }} - {{ $s->end_time }}
                    </div>
                    <div class="text-[11px] text-slate-400 flex items-center justify-between pt-2 border-t border-slate-800">
                        <span>Max Cap: <strong class="text-white">{{ $s->max_orders }}</strong> orders</span>
                        <form action="{{ route('admin.delivery.slots.destroy', $s) }}" method="POST" onsubmit="return confirm('Remove this slot?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-rose-400 hover:underline text-[10px]">Remove</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-4 p-8 text-center text-slate-500 bg-slate-900 rounded-2xl border border-slate-800">
                    No time slots configured. Click "+ Add Time Slot" to define delivery windows.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Add Pincode Modal -->
    <div x-show="pinModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs">
        <div @click.away="pinModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold text-white">Add Serviceable PIN Code</h3>
                <button @click="pinModal = false" class="text-slate-500 hover:text-white">✕</button>
            </div>
            <form action="{{ route('admin.delivery.pincodes.store') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">PIN Code *</label>
                        <input type="text" name="pincode" required placeholder="e.g. 400001" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Area Name *</label>
                        <input type="text" name="area_name" required placeholder="e.g. Fort / Colaba" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">City *</label>
                        <input type="text" name="city" value="Mumbai" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">State *</label>
                        <input type="text" name="state" value="Maharashtra" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Delivery Charge (₹) *</label>
                        <input type="number" step="0.01" min="0" name="delivery_charge" value="40" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Free Delivery Over (₹) *</label>
                        <input type="number" step="0.01" min="0" name="free_delivery_threshold" value="499" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Min Order Amount (₹) *</label>
                        <input type="number" step="0.01" min="0" name="min_order_amount" value="199" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Est. Delivery Hours *</label>
                        <input type="number" min="1" name="estimated_delivery_hours" value="2" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <button type="button" @click="pinModal = false" class="px-4 py-2 rounded-xl border border-slate-700 text-xs font-semibold text-slate-300 hover:bg-slate-800">Cancel</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-5 py-2 rounded-xl shadow-md">Add PIN Code</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Time Slot Modal -->
    <div x-show="slotModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs">
        <div @click.away="slotModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold text-white">Create Daily Delivery Slot</h3>
                <button @click="slotModal = false" class="text-slate-500 hover:text-white">✕</button>
            </div>
            <form action="{{ route('admin.delivery.slots.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Slot Title *</label>
                    <input type="text" name="slot_name" required placeholder="e.g. Morning Fresh (07:00 AM - 10:00 AM)" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Start Time (24h) *</label>
                        <input type="text" name="start_time" required placeholder="07:00" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">End Time (24h) *</label>
                        <input type="text" name="end_time" required placeholder="10:00" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Max Orders Limit *</label>
                        <input type="number" min="1" name="max_orders" value="50" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Sort Order</label>
                        <input type="number" name="sort_order" value="1" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <button type="button" @click="slotModal = false" class="px-4 py-2 rounded-xl border border-slate-700 text-xs font-semibold text-slate-300 hover:bg-slate-800">Cancel</button>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-5 py-2 rounded-xl shadow-md">Create Slot</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
