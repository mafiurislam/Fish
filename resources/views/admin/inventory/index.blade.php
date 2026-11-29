@extends('layouts.admin')

@section('title', 'Inventory & Stock')
@section('admin_title', 'Inventory & Stock Management')

@section('content')
<div class="space-y-6" x-data="{ adjustModal: false, selectedProduct: null }">

    <!-- Header Actions & Filters -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.inventory.logs') }}" class="bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-bold px-3.5 py-2 rounded-xl border border-slate-700 transition flex items-center gap-1.5">
                📜 Stock Movement Logs
            </a>
            <div class="flex items-center bg-slate-900 border border-slate-800 rounded-xl p-1 text-xs">
                <a href="{{ route('admin.inventory.index') }}" class="px-3 py-1 rounded-lg {{ !request('filter') ? 'bg-emerald-600 text-white font-bold' : 'text-slate-400 hover:text-white' }}">All</a>
                <a href="{{ route('admin.inventory.index', ['filter' => 'low']) }}" class="px-3 py-1 rounded-lg {{ request('filter') === 'low' ? 'bg-amber-600 text-white font-bold' : 'text-slate-400 hover:text-white' }}">Low Stock</a>
                <a href="{{ route('admin.inventory.index', ['filter' => 'out']) }}" class="px-3 py-1 rounded-lg {{ request('filter') === 'out' ? 'bg-rose-600 text-white font-bold' : 'text-slate-400 hover:text-white' }}">Out of Stock</a>
            </div>
        </div>

        <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex items-center gap-2">
            @if(request('filter'))
                <input type="hidden" name="filter" value="{{ request('filter') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product or SKU..." class="bg-slate-900 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white placeholder:text-slate-500 focus:outline-hidden focus:ring-1 focus:ring-emerald-500">
            <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white text-xs px-3 py-2 rounded-xl border border-slate-700">Search</button>
        </form>
    </div>

    <!-- Inventory Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950/60 uppercase text-[10px] text-slate-500 font-bold border-b border-slate-800">
                    <tr>
                        <th class="p-4">Product Name</th>
                        <th class="p-4">SKU / Category</th>
                        <th class="p-4">Current Stock</th>
                        <th class="p-4">Threshold</th>
                        <th class="p-4">Batch / Expiry</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/60">
                    @forelse($products as $prod)
                        <tr class="hover:bg-slate-800/40 transition">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-slate-800 border border-slate-700 overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($prod->primary_image_url)
                                            <img src="{{ $prod->primary_image_url }}" alt="{{ $prod->name }}" onerror="this.onerror=null;this.src='{{ asset('images/placeholders/grocery-default.svg') }}';" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-xs">📦</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-white">{{ $prod->name }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $prod->variants->count() }} registered variant(s)</div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="font-mono text-[11px] text-slate-400">{{ $prod->sku }}</div>
                                <div class="text-[11px] text-slate-500">{{ $prod->category?->name }}</div>
                            </td>
                            <td class="p-4">
                                <span class="text-sm font-bold {{ $prod->stock_quantity <= 0 ? 'text-rose-400' : ($prod->isLowStock() ? 'text-amber-400' : 'text-emerald-400') }}">
                                    {{ $prod->stock_quantity }} {{ $prod->base_unit }}
                                </span>
                            </td>
                            <td class="p-4 font-mono text-slate-400">
                                {{ $prod->low_stock_threshold ?? 5 }} {{ $prod->base_unit }}
                            </td>
                            <td class="p-4 text-[11px]">
                                @if($prod->batch_number)
                                    <span class="text-slate-300 font-mono block">Batch: {{ $prod->batch_number }}</span>
                                @endif
                                @if($prod->expiry_date)
                                    <span class="text-slate-500 block">Exp: {{ $prod->expiry_date->format('d M Y') }}</span>
                                @else
                                    <span class="text-slate-600 italic">None</span>
                                @endif
                            </td>
                            <td class="p-4">
                                @if($prod->stock_quantity <= 0)
                                    <span class="bg-rose-950/60 text-rose-400 border border-rose-800/60 px-2 py-0.5 rounded-full text-[10px] font-bold">Out of Stock</span>
                                @elseif($prod->isLowStock())
                                    <span class="bg-amber-950/60 text-amber-400 border border-amber-800/60 px-2 py-0.5 rounded-full text-[10px] font-bold">Low Stock</span>
                                @else
                                    <span class="bg-emerald-950/60 text-emerald-400 border border-emerald-800/60 px-2 py-0.5 rounded-full text-[10px] font-bold">Optimal</span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <button type="button"
                                        @click="selectedProduct = {{ json_encode(['id' => $prod->id, 'name' => $prod->name, 'unit' => $prod->base_unit, 'stock' => $prod->stock_quantity, 'variants' => $prod->variants]) }}; adjustModal = true"
                                        class="bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-400 border border-emerald-500/30 font-bold px-3 py-1.5 rounded-xl transition text-[11px]">
                                    ⚖️ Adjust Stock
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-500">
                                No inventory records match current filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <div class="p-4 border-t border-slate-800">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Recent Logs Preview -->
    @if($recentLogs->count() > 0)
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">Recent Movement Logs</h4>
                <a href="{{ route('admin.inventory.logs') }}" class="text-[11px] text-emerald-400 hover:underline">View All Logs →</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($recentLogs as $log)
                    <div class="bg-slate-950/50 border border-slate-800/80 rounded-xl p-3 flex items-center justify-between text-xs">
                        <div>
                            <div class="font-bold text-white">{{ $log->product?->name }}</div>
                            <div class="text-[10px] text-slate-500">
                                {{ $log->type }} • {{ $log->reason }} • By: {{ $log->user?->name ?? 'System' }}
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="font-bold font-mono {{ $log->quantity_change > 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                                {{ $log->quantity_change > 0 ? '+' : '' }}{{ $log->quantity_change }}
                            </span>
                            <div class="text-[10px] text-slate-500">{{ $log->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Stock Adjustment Modal -->
    <div x-show="adjustModal"
         x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs">
        <div @click.away="adjustModal = false" class="bg-slate-900 border border-slate-800 rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <h3 class="text-sm font-bold text-white">
                    Adjust Stock: <span class="text-emerald-400" x-text="selectedProduct?.name"></span>
                </h3>
                <button @click="adjustModal = false" class="text-slate-500 hover:text-white">✕</button>
            </div>

            <form action="{{ route('admin.inventory.adjust') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="product_id" :value="selectedProduct?.id">

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Adjustment Type *</label>
                    <select name="type" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                        <option value="inward">Inward (New Stock Purchase / Arrival)</option>
                        <option value="adjustment">Manual Correction (Audit Count)</option>
                        <option value="spoilage">Spoilage / Damage / Waste (Deduction)</option>
                    </select>
                </div>

                <template x-if="selectedProduct?.variants && selectedProduct.variants.length > 0">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Apply to Specific Variant (Optional)</label>
                        <select name="variant_id" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                            <option value="">-- Apply to Base Product Stock --</option>
                            <template x-for="v in selectedProduct.variants" :key="v.id">
                                <option :value="v.id" x-text="v.name + ' (Current: ' + v.stock_quantity + ')'"></option>
                            </template>
                        </select>
                    </div>
                </template>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Quantity Amount *</label>
                    <div class="flex items-center gap-2">
                        <input type="number" step="0.01" min="0.01" name="quantity" required placeholder="e.g. 50" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                        <span class="text-xs text-slate-400 font-mono px-3 py-2 bg-slate-800 rounded-xl" x-text="selectedProduct?.unit"></span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Batch Number</label>
                        <input type="text" name="batch_number" placeholder="e.g. BATCH-2026-X" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-300 mb-1">Expiry Date</label>
                        <input type="date" name="expiry_date" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1">Reason / Note *</label>
                    <input type="text" name="reason" required placeholder="e.g. Fresh harvest delivery received from mandi" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white focus:outline-hidden">
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-slate-800">
                    <button type="button" @click="adjustModal = false" class="px-4 py-2 rounded-xl border border-slate-700 text-xs font-semibold text-slate-300 hover:bg-slate-800 transition">
                        Cancel
                    </button>
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-5 py-2 rounded-xl shadow-md transition">
                        Save Inventory Adjustment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
