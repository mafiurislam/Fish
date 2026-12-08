@extends('layouts.admin')

@section('title', 'Manage Products')
@section('admin_title', 'Products')

@section('content')
<div class="space-y-5">

    <!-- Action Bar & Filter Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3.5 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.products.create') }}" class="flex-1 sm:flex-initial justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs px-4 py-2.5 rounded-xl shadow-xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>+ Upload Product</span>
            </a>
            <a href="{{ route('admin.products.import.view') }}" class="bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold px-3 py-2.5 rounded-xl border border-slate-200 transition">
                📥 CSV
            </a>
            <a href="{{ route('admin.products.export.csv') }}" class="bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-bold px-3 py-2.5 rounded-xl border border-slate-200 transition">
                📤 Export
            </a>
        </div>

        <!-- Search & Filter Form -->
        <form action="{{ route('admin.products.index') }}" method="GET" class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2">
            <div class="relative col-span-2 sm:col-span-1">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search products..."
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-8 pr-3 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-500/20">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            
            <select name="category_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-slate-700 focus:outline-hidden">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <select name="stock_status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-2.5 py-2 text-xs text-slate-700 focus:outline-hidden">
                <option value="">All Stock</option>
                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Low Stock</option>
                <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Out of Stock</option>
            </select>
        </form>
    </div>

    <!-- Mobile Card View (Visible on mobile devices for effortless product management) -->
    <div class="grid grid-cols-1 gap-3 md:hidden">
        @forelse($products as $prod)
            @php
                $primaryMedia = $prod->images->firstWhere('is_primary', true) ?? $prod->images->first();
                $isVideo = $primaryMedia && $primaryMedia->is_video;
            @endphp
            <div class="bg-white border border-slate-200/80 rounded-2xl p-3.5 shadow-xs space-y-3">
                <div class="flex items-start gap-3">
                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0 flex items-center justify-center relative">
                        @if($isVideo)
                            <video src="{{ $primaryMedia->url }}" preload="metadata" class="w-full h-full object-cover" muted playsinline></video>
                            <span class="absolute bottom-1 right-1 bg-slate-900/80 text-white text-[8px] font-bold px-1 py-0.2 rounded">▶ VIDEO</span>
                        @else
                            <img src="{{ $prod->main_image_url }}" loading="lazy" alt="{{ $prod->name }}" onerror="this.onerror=null;this.src='/images/nkd-logo.jpg';" class="w-full h-full object-cover">
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-2">
                            <a href="{{ route('admin.products.edit', $prod->id) }}" class="font-extrabold text-sm text-slate-900 hover:text-emerald-600 truncate block">
                                {{ $prod->name }}
                            </a>
                            <form action="{{ route('admin.products.toggle-active', $prod->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $prod->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500 border border-slate-200' }}">
                                    {{ $prod->is_active ? 'Active' : 'Off' }}
                                </button>
                            </form>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 mt-1 text-xs">
                            <span class="font-black text-emerald-700 text-sm">₹{{ number_format($prod->base_price, 2) }}</span>
                            @if($prod->formatted_per_piece_price !== null)
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-md text-[10px] font-extrabold">
                                    ₹{{ $prod->formatted_per_piece_price }} per pieces
                                </span>
                            @endif
                            <span class="text-slate-300">•</span>
                            <span class="font-bold {{ $prod->stock_quantity <= 0 ? 'text-rose-600' : 'text-slate-700' }}">
                                Stock: {{ (float)$prod->stock_quantity }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5 mt-1.5 text-[10px] text-slate-500">
                            <span class="bg-slate-100 px-2 py-0.5 rounded-md font-semibold">
                                Min: {{ (float)($prod->min_order_quantity ?? 1) }}
                            </span>
                            <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded-md font-semibold">
                                📷 {{ $prod->images->count() }} Media
                            </span>
                        </div>
                    </div>
                </div>

                <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2 text-xs">
                    <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition">
                        🌐 View
                    </a>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.products.edit', $prod->id) }}" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition">
                            ✏️ Edit
                        </a>
                        <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold border border-rose-200 transition">
                                🗑️ Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-8 text-center text-xs text-slate-400">
                No products found. Tap "+ Upload Product" above to add one.
            </div>
        @endforelse
    </div>

    <!-- Desktop Products Table -->
    <div class="hidden md:block bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 uppercase text-[10px] text-slate-400 font-bold border-b border-slate-200/80 tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4">Product</th>
                        <th class="py-3.5 px-4">Price</th>
                        <th class="py-3.5 px-4">Stock</th>
                        <th class="py-3.5 px-4">Min Order</th>
                        <th class="py-3.5 px-4">Gallery</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                        @php
                            $primaryMedia = $prod->images->firstWhere('is_primary', true) ?? $prod->images->first();
                            $isVideo = $primaryMedia && $primaryMedia->is_video;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-4 min-w-[220px]">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-xl overflow-hidden bg-slate-50 border border-slate-200 flex-shrink-0 relative flex items-center justify-center">
                                        @if($isVideo)
                                            <video src="{{ $primaryMedia->url }}" preload="metadata" class="w-full h-full object-cover" muted playsinline></video>
                                            <span class="absolute bottom-0.5 right-0.5 bg-slate-900/80 text-white text-[8px] font-bold px-1 rounded">▶</span>
                                        @else
                                            <img src="{{ $prod->main_image_url }}" loading="lazy" alt="{{ $prod->name }}" onerror="this.onerror=null;this.src='/images/nkd-logo.jpg';" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.products.edit', $prod->id) }}" class="font-bold text-slate-900 hover:text-emerald-600 transition block truncate max-w-xs">
                                            {{ $prod->name }}
                                        </a>
                                        <div class="text-[10px] text-slate-400 mt-0.5">
                                            {{ $prod->category->name ?? 'General' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-extrabold text-slate-900 text-sm font-heading">
                                    ₹{{ number_format($prod->base_price, 2) }}
                                </div>
                                @if($prod->formatted_per_piece_price !== null)
                                    <div class="mt-0.5 inline-flex items-center bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-0.5 rounded-md text-[10px] font-extrabold">
                                        ₹{{ $prod->formatted_per_piece_price }} per pieces
                                    </div>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-bold {{ $prod->stock_quantity <= 0 ? 'text-rose-600' : 'text-emerald-700' }}">
                                    {{ (float)$prod->stock_quantity }} pcs
                                </div>
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                                    Min: {{ (float)($prod->min_order_quantity ?? 1) }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="bg-blue-50 text-blue-700 border border-blue-200/60 px-2.5 py-1 rounded-lg text-[11px] font-bold">
                                    {{ $prod->images->count() }} {{ $prod->images->count() === 1 ? 'file' : 'files' }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <form action="{{ route('admin.products.toggle-active', $prod->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase transition {{ $prod->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 border border-slate-200 hover:bg-slate-200' }}">
                                        {{ $prod->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>

                            <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('products.show', $prod->slug) }}" target="_blank" class="text-slate-500 hover:text-slate-800 font-bold">
                                    View
                                </a>
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product permanently?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 font-bold transition">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($products->hasPages())
        <div class="p-3 bg-white rounded-2xl border border-slate-200/80">
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection
