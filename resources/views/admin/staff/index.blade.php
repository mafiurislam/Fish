@extends('layouts.admin')

@section('title', 'Manage Staff & Roles')
@section('admin_title', 'Staff Users & Administrative Permissions')

@section('content')
<div class="space-y-6" x-data="{ addModal: false, editModal: false, currentMember: null }">

    <!-- Top Action Bar -->
    <div class="flex items-center justify-between">
        <p class="text-xs text-slate-400">Manage administrator privileges and operations staff who fulfill orders and update stock.</p>
        <button @click="addModal = true" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-md transition flex items-center gap-1.5">
            <span>+</span> Add Team Member
        </button>
    </div>

    <!-- Staff Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950/60 uppercase text-[10px] text-slate-500 font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">System Role</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Added On</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($staffMembers as $member)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-xs text-emerald-400">
                                        {{ substr($member->name, 0, 1) }}
                                    </div>
                                    <div class="font-bold text-white">
                                        {{ $member->name }}
                                        @if($member->id === auth()->id())
                                            <span class="text-[9px] bg-slate-800 text-slate-400 px-1.5 py-0.5 rounded border border-slate-700 ml-1">You</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 font-mono text-slate-300">
                                {{ $member->email }}
                            </td>
                            <td class="p-4 font-mono text-slate-400">
                                {{ $member->phone ?? 'N/A' }}
                            </td>
                            <td class="p-4">
                                @if($member->role === 'admin')
                                    <span class="bg-purple-950/60 text-purple-400 border border-purple-800 px-2 py-0.5 rounded-full text-[10px] font-bold">ADMINISTRATOR</span>
                                @else
                                    <span class="bg-blue-950/60 text-blue-400 border border-blue-800 px-2 py-0.5 rounded-full text-[10px] font-bold">STORE STAFF</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($member->is_active)
                                    <span class="text-emerald-400 font-bold text-[11px] flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </span>
                                @else
                                    <span class="text-rose-400 font-bold text-[11px] flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Disabled
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-400 text-[11px]">
                                {{ $member->created_at->format('d M Y') }}
                            </td>
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if($member->id !== auth()->id())
                                        <form action="{{ route('admin.staff.destroy', $member) }}" method="POST" onsubmit="return confirm('Remove access for {{ $member->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 hover:bg-rose-950/40 rounded-lg text-slate-500 hover:text-rose-400 transition" title="Delete">
                                                🗑️
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500">No staff accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Team Member Modal -->
    <div x-show="addModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs">
        <div @click.away="addModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold text-white">Create Staff / Admin Account</h3>
                <button @click="addModal = false" class="text-slate-500 hover:text-white">✕</button>
            </div>
            <form action="{{ route('admin.staff.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Full Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Vikram Sharma" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Email Address *</label>
                    <input type="email" name="email" required placeholder="vikram@grambazar.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Phone Number *</label>
                    <input type="text" name="phone" required placeholder="9876543210" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Role *</label>
                    <select name="role" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                        <option value="staff">Store Staff (Order Packing & Inventory)</option>
                        <option value="admin">Administrator (Full Access)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Initial Password *</label>
                    <input type="password" name="password" required placeholder="Min 6 characters" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                </div>
                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <button type="button" @click="addModal = false" class="px-4 py-2 rounded-xl border border-slate-700 text-xs font-semibold text-slate-300 hover:bg-slate-800">Cancel</button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-5 py-2 rounded-xl shadow-md">Create Account</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
